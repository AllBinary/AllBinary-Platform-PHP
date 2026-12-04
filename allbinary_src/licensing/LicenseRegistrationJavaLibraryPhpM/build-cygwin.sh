#!/usr/bin/env bash

# Builds a PHP source tree from the generated PHP files (one per Java file) and checks it with jcheck/jcheck.php of the
# runtime: every file of the project loads through the runtime autoloader (PHP parses it, declares its classes with
# their superclasses and interfaces, and runs the Java static initializers), every class it refers to is declared,
# every method, static field and field it uses is declared somewhere, and every variable it reads is assigned.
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

# Tier 3: jcheck runs every static initializer of the program (runtime, dependencies, project); one that leaves a Java
# exception prints "PHP static initializer <class> left exception <type>" and is reset, a PHP error fails the check, and
# the run ends with "PHP static initializers run: N (K left an exception)" (a run without that line fails the module).
# memory_limit 3500M keeps php under 4 GB.
check_output="$check_dir/jcheck.out"
"$php" -n -d memory_limit=3500M -d error_reporting=-1 -d display_errors=stderr "$(cygpath -m "$jcheck")" "$(cygpath -m "$check_dir/lib")" "$(cygpath -m "$check_dir/project")" < /dev/null > "$check_output"
status=$?
cat "$check_output"

echo "PHP files checked: $project_count"
if ! grep -q '^PHP static initializers run: ' "$check_output"; then
    echo "PHP build failures: jcheck printed no static initializer count line" >&2
    status=1
fi
if [ "$status" -ne 0 ]; then
    echo "PHP build failures: jcheck exit $status" >&2
    if [ "$fail_on_error" = "true" ]; then
        exit 1
    fi
fi
exit 0
