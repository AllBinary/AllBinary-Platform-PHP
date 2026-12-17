#!/usr/bin/env bash

# Builds a PHP source tree from the generated PHP files (one per Java file) and checks it with jcheck/jcheck.php of the
# runtime: every file of the project loads through the runtime autoloader (PHP parses it, declares its classes with
# their superclasses and interfaces, and runs the Java static initializers), every class it refers to is declared,
# every method, static field, field and function it uses is declared somewhere, and every variable it reads is assigned.
# Same arguments as the Perl and Raku builds (the PHP poms are copies of the Raku poms):
#   build-cygwin.sh sourceDir libDir dependencyLibDir php failOnError dependencyDir... runtimeDir
# The dependency directories are the source directories of the dependency closure (farthest first), the unpacked
# META-INF/php/lib of the dependency jars, and the runtime J2SEForPhpLibraryPhpM last (later copies win).
# PHP runs with -n (no php.ini). The check runs in a short folder under TMPDIR (Windows paths over 260 characters).

set -uo pipefail

export PATH="/usr/local/bin:/usr/bin:/bin:$PATH"

source_dir="$(cygpath -u "$1")"
lib_dir="$(cygpath -u "$2")"
dependency_lib_dir="$(cygpath -u "$3")"
php="$(cygpath -u "$4")"
fail_on_error="$5"
shift 5

rm -rf "$lib_dir" "$dependency_lib_dir"
mkdir -p "$lib_dir" "$dependency_lib_dir"

copy_sources() {
    local input_dir="$1"
    local output_dir="$2"
    # Stream the tree once. Forking mkdir and cp for each file takes minutes on Windows.
    (cd "$input_dir" && find . -type f -name '*.php' -print0 | tar --null -T - -cf -) | tar -xf - -C "$output_dir"
}

jcheck=
for dependency_dir in "$@"; do
    dependency_dir="$(cygpath -u "$dependency_dir")"
    if [ -d "$dependency_dir" ]; then
        copy_sources "$dependency_dir" "$dependency_lib_dir"
        [ -f "$dependency_dir/jcheck/jcheck.php" ] && jcheck="$dependency_dir/jcheck/jcheck.php"
    else
        echo "Warning: PHP dependency source directory does not exist: $dependency_dir" >&2
    fi
done

if [ -d "$source_dir" ]; then
    copy_sources "$source_dir" "$lib_dir"
fi

project_count="$(find "$lib_dir" -type f -name '*.php' | wc -l)"
if [ "$project_count" -eq 0 ]; then
    echo "PHP files checked: 0 (no converted code)"
    exit 0
fi
if [ -z "$jcheck" ]; then
    echo "PHP build failure: the runtime jcheck/jcheck.php was not given (php.runtime.directory)" >&2
    exit 1
fi

check_parent="${TMPDIR:-/tmp}"
check_dir="$(mktemp -d "$check_parent/ph.XXXXXXXX")" || exit 1
cleanup_check_dir() {
    if [[ -n "$check_dir" && "$check_dir" == "$check_parent"/ph.* ]]; then
        rm -rf -- "$check_dir"
    fi
}
trap cleanup_check_dir EXIT
mkdir -p "$check_dir/lib" "$check_dir/project"
copy_sources "$dependency_lib_dir" "$check_dir/lib"
copy_sources "$lib_dir" "$check_dir/lib"
copy_sources "$lib_dir" "$check_dir/project"

# Integration (2026-12-16): jcheck runs every static initializer of the program (runtime, dependencies, project); one that
# leaves a Java exception prints "PHP static initializer <class> left exception <type>" and is reset; a PHP error (fatal,
# parse error, warning, undefined class/method/function) fails the check. The run must end (stdout, CR stripped, last two
# non-empty lines) with exactly "PHP static initializers key: <this build's random key>" and "PHP static initializers run:
# N (K left an exception)" where K is the number of reset lines printed; php must exit 0 within PHP_RUN_TIMEOUT seconds
# (default 1200). An exit inside an initializer, a crash, a timeout, a missing/fake/old key line or count line, or output
# after the count line fails the module. No retries. memory_limit 3500M keeps php under 4 GB.
key="$(od -An -N12 -tx1 /dev/urandom | tr -d ' \n')"
if [ "${#key}" -ne 24 ]; then
    echo "PHP build failure: no random key" >&2
    exit 1
fi
check_output="$check_dir/jcheck.out"
timeout -k 10 "${PHP_RUN_TIMEOUT:-1200}" "$php" -n -d memory_limit=3500M -d error_reporting=-1 -d display_errors=stderr "$(cygpath -m "$jcheck")" "$(cygpath -m "$check_dir/lib")" "$(cygpath -m "$check_dir/project")" "$key" < /dev/null > "$check_output"
status=$?
cat "$check_output"
echo "PHP files checked: $project_count"

failure=
if [ "$status" -ne 0 ]; then
    failure="jcheck exit $status (124 = timeout)"
fi
tr -d '\r' < "$check_output" > "$check_output.lf"
last=
before=
while IFS= read -r line; do
    if [ -n "$line" ]; then
        before="$last"
        last="$line"
    fi
done < "$check_output.lf"
resets="$(grep -cE '^PHP static initializer [A-Za-z0-9_.]+ left exception [A-Za-z0-9_.]+$' "$check_output.lf")"
count_re='^PHP static initializers run: [0-9]+ \(([0-9]+) left an exception\)$'
if [ -z "$failure" ]; then
    if [ "$before" != "PHP static initializers key: $key" ]; then
        failure="the line before the count line is not this build's key line"
    elif [[ ! "$last" =~ $count_re ]]; then
        failure="the last line is not the static initializer count line"
    elif [ "${BASH_REMATCH[1]}" != "$resets" ]; then
        failure="the count line says ${BASH_REMATCH[1]} left an exception but $resets reset lines were printed"
    fi
fi
if [ -n "$failure" ]; then
    echo "PHP build failures: $failure" >&2
    if [ "$fail_on_error" = "true" ]; then
        exit 1
    fi
    exit 0
fi
echo "PHP run checked: $(basename "$(dirname "$(dirname "$(dirname "$source_dir")")")") key line ok, $resets left an exception"
exit 0
