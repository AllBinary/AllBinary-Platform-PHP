<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file;

class FilePathUtil extends \java\lang\Object_ {
    public static $jci_FilePathUtil = false;

    public static function jclinit() {
        if (self::$jci_FilePathUtil) {
            return;
        }
        self::$jci_FilePathUtil = true;
    }

    public function initFields_FilePathUtil() {
        return $this;
    }
    public function jinit_FilePathUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_FilePathUtil();
        return $this;
    }
    public static function adjust_1($path) {
        $abPathData = \org\allbinary\logic\io\path\AbPathData::getInstance_0();
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        $filePathData = \org\allbinary\logic\io\file\FilePathData::getInstance_0();
        if ($stringValidationUtil->isEmpty_1($path)) {
            return $filePathData->PATH_START;
        }
        $path = \JS::replace_2($path, $abPathData->SEPARATORCHAR, $filePathData->SEPARATORCHAR);
        return $path;
    }
}

\org\allbinary\logic\io\file\FilePathUtil::jclinit();

