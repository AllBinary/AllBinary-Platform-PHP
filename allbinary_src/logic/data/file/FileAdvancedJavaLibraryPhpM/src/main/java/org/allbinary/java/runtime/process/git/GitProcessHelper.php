<?php
// Generated Code Do Not Modify
namespace org\allbinary\java\runtime\process\git;

class GitProcessHelper extends \java\lang\Object_ {
    public $trackedStrings = null;
    public static $jci_GitProcessHelper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GitProcessHelper) {
            return;
        }
        self::$jci_GitProcessHelper = true;
        self::$instance = (new \org\allbinary\java\runtime\process\git\GitProcessHelper())->jinit_GitProcessHelper_0();
    }

    public function initFields_GitProcessHelper() {
        $this->trackedStrings = \org\allbinary\logic\io\file\directory\TrackedStrings::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_GitProcessHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_GitProcessHelper();
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $THIS_IS_SLOW = 'This is slow consider path exclusion instead';
        $logUtil->putF_3($THIS_IS_SLOW, $this, $commonStrings->CONSTRUCTOR);
        return $this;
    }
    public function trackedFiles_2($rootAsString, $pathspec) {
        return $this->trackedFiles_3($rootAsString, $pathspec, '.java');
    }
    public function trackedFiles_3($rootAsString, $pathspec, $suffix) {
        $process = (new \org\allbinary\java\runtime\process\git\ProcessBuilder())->jinit_ProcessBuilder_7($this->trackedStrings->GIT_COMMAND, $this->trackedStrings->CHANGE_DIRECTORY_OPTION, $rootAsString, $this->trackedStrings->LIST_FILES_COMMAND, $this->trackedStrings->SEP_BY_NULL_CHAR_INSTEAD_OF_NEW_LINE, $this->trackedStrings->PATHSPEC_SEPARATOR, $pathspec)->redirectError_1(\org\allbinary\java\runtime\process\git\ProcessBuilder::$Redirect->INHERIT)->start_0();
        $output = $process->getInputStream_0()->readAllBytes_0();
        $exitCode = $process->waitFor_0();
        if (($exitCode != 0)) {
            throw \JR::t((new \java\lang\IllegalStateException())->jinit_IllegalStateException_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('git ls-files failed for ')->append_1($rootAsString)->append_1(' with exit code ')->appendint_1($exitCode)->toString_0()));
        }
        $files = (new \java\util\ArrayList())->jinit_ArrayList_0();
        $start = 0;
        $relativePath = null;
        $index = 0;
        for (; ($index < \count($output)); $index = \JR::i32($index + 1)) {
            if (($output[$index] == 0)) {
                $relativePath = \JR::newString($output, $start, \JR::i32($index - $start), \java\nio\charset\StandardCharsets::$UTF_8);
                if (\JS::endsWith_1($relativePath, $suffix)) {
                    $files->add_1($relativePath);
                }
                $start = \JR::i32($index + 1);
            }
        }
        return $files;
    }
    public function isTracked_1($file) {
        try {
            $nativeFile = \org\allbinary\logic\io\file\AbFileNativeUtil::get_1($file);
            $parentFile = $nativeFile->getParentFile_0();
            $process = (new \org\allbinary\java\runtime\process\git\ProcessBuilder())->jinit_ProcessBuilder_7($this->trackedStrings->GIT_COMMAND, $this->trackedStrings->CHANGE_DIRECTORY_OPTION, $parentFile->getPath_0(), $this->trackedStrings->LIST_FILES_COMMAND, $this->trackedStrings->ERROR_UNMATCH_OPTION, $this->trackedStrings->PATHSPEC_SEPARATOR, $nativeFile->getName_0())->redirectErrorStream_1(true)->start_0();
            $process->getInputStream_0()->readAllBytes_0();
            return ($process->waitFor_0() == 0);
        } catch (\Throwable $jxN78890) {
            $jcN78890 = \JR::caught($jxN78890);
            if (($jcN78890 instanceof \java\lang\Exception)) {
                $e = $jcN78890;
            return false;
            } else {
                throw $jxN78890;
            }
        }
    }
}

\org\allbinary\java\runtime\process\git\GitProcessHelper::jclinit();

