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
        } catch (\Throwable $jxN67252) {
            $jcN67252 = \JR::caught($jxN67252);
            if (($jcN67252 instanceof \java\lang\Exception)) {
                $e = $jcN67252;
            \org\allbinary\logic\communication\log\PreLogUtil::putSE_4('Exception Wrapping Files', 'FileWrapperUtil', 'wrapFiles', $e);
            return \JR::newArray(0, null);
            } else {
                throw $jxN67252;
            }
        }
    }
    public static function wrapFile_1($file) {
        try {
            return (new \org\allbinary\logic\io\file\AbFile())->jinit_AbFile_1($file);
        } catch (\Throwable $jxN67686) {
            $jcN67686 = \JR::caught($jxN67686);
            if (($jcN67686 instanceof \java\lang\Exception)) {
                $e = $jcN67686;
            \org\allbinary\logic\communication\log\PreLogUtil::putSE_4('Exception Wrapping File', 'FileWrapperUtil', 'wrapFile', $e);
            return \org\allbinary\logic\io\file\AbFile::$NULL_FILE;
            } else {
                throw $jxN67686;
            }
        }
    }
}

\org\allbinary\logic\io\file\FileWrapperUtil::jclinit();

