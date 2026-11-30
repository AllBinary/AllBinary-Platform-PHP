<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\path;

class PathUtil extends \java\lang\Object_ {
    public $abPathData = null;
    public $filePathData = null;
    public static $jci_PathUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PathUtil) {
            return;
        }
        self::$jci_PathUtil = true;
        self::$instance = (new \org\allbinary\logic\io\path\PathUtil())->jinit_PathUtil_0();
    }

    public function initFields_PathUtil() {
        $this->abPathData = \org\allbinary\logic\io\path\AbPathData::getInstance_0();
        $this->filePathData = \org\allbinary\logic\io\file\FilePathData::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_PathUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_PathUtil();
        return $this;
    }
    public function getExtensionWithAbFilePath_1($abFilePath) {
        return $this->abPathData->getExtension_1($abFilePath->toString_0());
    }
    public function getExtensionWithAbPath_1($abPath) {
        return $this->abPathData->getExtension_1($abPath->toString_0());
    }
    public function getWithoutExtensionWithAbFilePath_1($abFilePath) {
        return $this->getWithoutExtension_1($abFilePath->toString_0());
    }
    public function getWithoutExtensionWithAbPath_1($abPath) {
        return $this->getWithoutExtension_1($abPath->toString_0());
    }
    public function getWithoutExtension_1($filePath) {
        $indexOfFileExtensionDelmiter = $this->abPathData->getExtensionIndex_1($filePath);
        $pathWithoutExtension = $filePath;
        if (($indexOfFileExtensionDelmiter >= 0)) {
            $pathWithoutExtension = \JS::substring_2($filePath, 0, $indexOfFileExtensionDelmiter);
        }
        return $pathWithoutExtension;
    }
    public function isValid_1($path) {
        if ($this->isValidStart_1($path)) {
            if ($this->isValidEnd_1($path)) {
                return true;
            }
        }
        return false;
    }
    public function isValidStart_1($path) {
        if (((\JS::charAt_1($path, 0) == $this->abPathData->SEPARATORCHAR) || (\JS::charAt_1($path, 0) == 46))) {
            return true;
        } else {
            return false;
        }
    }
    public function isValidEnd_1($path) {
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        if ($stringValidationUtil->isEmpty_1($path)) {
            return false;
        }
        if ((\JS::charAt_1($path, \JR::i32(\JS::length_0($path) - 1)) == $this->abPathData->SEPARATORCHAR)) {
            return true;
        } else {
            return false;
        }
    }
    public function adjustStart_1($path) {
        if ((!$this->isValidStart_1($path))) {
            $path = (\JR::s($this->abPathData->SEPARATOR) . \JR::s($path));
        }
        return $path;
    }
    public function adjustEnd_1($path) {
        if ((!$this->isValidEnd_1($path))) {
            $path = (\JR::s($path) . \JR::s($this->abPathData->SEPARATOR));
        }
        return $path;
    }
    public function adjust_1($path) {
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        if ($stringValidationUtil->isEmpty_1($path)) {
            return $this->abPathData->SEPARATOR;
        }
        if ((\JS::indexOf_1($path, "\\") >= 0)) {
            $path = \JS::replace_2($path, 92, $this->abPathData->SEPARATORCHAR);
        }
        return $path;
    }
    public function removeNameFromPath_1($path) {
        $endIndex = \JS::lastIndexOf_1($path, $this->abPathData->SEPARATOR);
        if (($endIndex < 0)) {
            $endIndex = \JS::lastIndexOf_1($path, $this->filePathData->SEPARATORCHAR);
        }
        if (($endIndex < 0)) {
            return \org\allbinary\logic\io\path\AbPath::createAbPath_0();
        }
        if ((\JS::length_0($path) == \JR::i32($endIndex + 1))) {
            return $this->removeNameFromPath_1(\JS::substring_2($path, 0, \JR::i32($endIndex - 1)));
        } else {
            $pathWithoutName = \JS::substring_2($path, 0, $endIndex);
            return (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($pathWithoutName, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        }
    }
}

\org\allbinary\logic\io\path\PathUtil::jclinit();

