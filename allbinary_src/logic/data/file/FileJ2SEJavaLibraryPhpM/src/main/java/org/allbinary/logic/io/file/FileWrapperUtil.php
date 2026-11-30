<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file;

class FileWrapperUtil extends \java\lang\Object_ {
    public static $jci_FileWrapperUtil = false;

    public static function jclinit() {
        if (self::$jci_FileWrapperUtil) {
            return;
        }
        self::$jci_FileWrapperUtil = true;
    }

    public function initFields_FileWrapperUtil() {
        return $this;
    }

    public function jinit_FileWrapperUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_FileWrapperUtil();
        return $this;
    }
    public static function wrapFiles_1($files) {
        try {
            $abFileArray = \JR::newArray(\count($files), null);
            $index = \JR::i32(\count($files) - 1);
            for (; ($index >= 0); $index = \JR::i32($index - 1)) {
                $abFileArray[$index] = (new \org\allbinary\logic\io\file\AbFile())->jinit_AbFile_1($files[$index]);
            }
            return $abFileArray;
        } catch (\Throwable $jxN67238) {
            $jcN67238 = \JR::caught($jxN67238);
            if (($jcN67238 instanceof \java\lang\Exception)) {
                $e = $jcN67238;
            \org\allbinary\logic\communication\log\PreLogUtil::putSE_4('Exception Wrapping Files', 'FileWrapperUtil', 'wrapFiles', $e);
            return \JR::newArray(0, null);
            } else {
                throw $jxN67238;
            }
        }
    }
    public static function wrapFile_1($file) {
        try {
            return (new \org\allbinary\logic\io\file\AbFile())->jinit_AbFile_1($file);
        } catch (\Throwable $jxN67672) {
            $jcN67672 = \JR::caught($jxN67672);
            if (($jcN67672 instanceof \java\lang\Exception)) {
                $e = $jcN67672;
            \org\allbinary\logic\communication\log\PreLogUtil::putSE_4('Exception Wrapping File', 'FileWrapperUtil', 'wrapFile', $e);
            return \org\allbinary\logic\io\file\AbFile::$NULL_FILE;
            } else {
                throw $jxN67672;
            }
        }
    }
}

\org\allbinary\logic\io\file\FileWrapperUtil::jclinit();

