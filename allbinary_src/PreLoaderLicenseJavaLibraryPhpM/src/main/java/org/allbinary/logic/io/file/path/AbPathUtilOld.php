<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file\path;

class AbPathUtilOld extends \java\lang\Object_ {
    public $logUtil = null;
    public $abPathData = null;
    public $filePathData = null;
    public static $jci_AbPathUtilOld = false;
    public static $instance = null;
    public static $MIN = 4;

    public static function jclinit() {
        if (self::$jci_AbPathUtilOld) {
            return;
        }
        self::$jci_AbPathUtilOld = true;
        self::$instance = (new \org\allbinary\logic\io\file\path\AbPathUtilOld())->jinit_AbPathUtilOld_0();
    }

    public function initFields_AbPathUtilOld() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->abPathData = \org\allbinary\logic\io\path\AbPathData::getInstance_0();
        $this->filePathData = \org\allbinary\logic\io\file\FilePathData::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AbPathUtilOld_0() {
        $this->jinit_Object_0();
        $this->initFields_AbPathUtilOld();
        return $this;
    }
    public function getExtension_1_AbFilePath($abFilePath) {
        return $this->getExtension_1($abFilePath->toString_0());
    }
    public function getExtension_1_AbPath($abPath) {
        return $this->getExtension_1($abPath->toString_0());
    }
    public function getExtension_1_String($filePath) {
        if ((\JS::length_0($filePath) < self::$MIN)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Could not be a file path since its less that 4 characters'));
        }
        $beginIndex = \JR::i32(\JS::length_0($filePath) - self::$MIN);
        $extension = \JS::substring_1($filePath, \JR::i32($beginIndex + 1));
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('FileExtension: ' . \JR::s($extension)), $this, 'getExtension()');
        }
        return $extension;
    }
    public function getWithoutExtension_1_AbFilePath($abFilePath) {
        return $this->getWithoutExtension_1($abFilePath->toString_0());
    }
    public function getWithoutExtension_1_AbPath($abPath) {
        return $this->getWithoutExtension_1($abPath->toString_0());
    }
    public function getWithoutExtension_1_String($filePath) {
        if ((\JS::length_0($filePath) < self::$MIN)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Could not be a file path since its less that 4 characters'));
        }
        $endIndex = \JR::i32(\JS::length_0($filePath) - self::$MIN);
        $pathWithoutExtension = \JS::substring_2($filePath, 0, $endIndex);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('FileWithoutExtension: ' . \JR::s($pathWithoutExtension)), $this, 'getWithoutExtension()');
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
        if ((\JS::charAt_1($path, 0) == $this->abPathData->SEPARATORCHAR)) {
            return true;
        } else {
            return false;
        }
    }
    public function isValidEnd_1($path) {
        if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($path)) {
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
        if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($path)) {
            return $this->abPathData->SEPARATOR;
        }
        if ((\JS::indexOf_1($path, "\\") >= 0)) {
            $path = \JS::replace_2($path, 92, $this->abPathData->SEPARATORCHAR);
        }
        return $path;
    }
    public function getNameFromPath_1($categoryPath) {
        $endIndex = \JS::lastIndexOf_1($categoryPath, $this->abPathData->SEPARATOR);
        if (($endIndex < 0)) {
            $endIndex = \JS::lastIndexOf_1($categoryPath, $this->filePathData->SEPARATORCHAR);
        }
        if (($endIndex < 0)) {
            return $categoryPath;
        }
        if ((\JS::length_0($categoryPath) == \JR::i32($endIndex + 1))) {
            $categoryName = \JS::substring_2($categoryPath, 0, $endIndex);
            return $this->getNameFromPath_1($categoryName);
        } else {
            $categoryName = \JS::substring_1($categoryPath, \JR::i32($endIndex + 1));
            return $categoryName;
        }
    }
    public function removeNameFromPath_1($categoryPath) {
        $endIndex = \JS::lastIndexOf_1($categoryPath, $this->abPathData->SEPARATOR);
        if (($endIndex < 0)) {
            $endIndex = \JS::lastIndexOf_1($categoryPath, $this->filePathData->SEPARATORCHAR);
        }
        if (($endIndex < 0)) {
            return \org\allbinary\logic\io\path\AbPath::createAbPath_0();
        }
        if ((\JS::length_0($categoryPath) == \JR::i32($endIndex + 1))) {
            return $this->removeNameFromPath_1(\JS::substring_2($categoryPath, 0, \JR::i32($endIndex - 1)));
        } else {
            $categoryName = \JS::substring_2($categoryPath, 0, $endIndex);
            return (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($categoryName, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        }
    }
    public function getExtension_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->getExtension_1_String($a1);
        }
        if (\JR::isA($a1, 'AbFilePath')) {
            return $this->getExtension_1_AbFilePath($a1);
        }
        if (\JR::isA($a1, 'AbPath')) {
            return $this->getExtension_1_AbPath($a1);
        }
        return $this->getExtension_1_String($a1);
    }
    public function getWithoutExtension_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->getWithoutExtension_1_String($a1);
        }
        if (\JR::isA($a1, 'AbFilePath')) {
            return $this->getWithoutExtension_1_AbFilePath($a1);
        }
        if (\JR::isA($a1, 'AbPath')) {
            return $this->getWithoutExtension_1_AbPath($a1);
        }
        return $this->getWithoutExtension_1_String($a1);
    }
}

\org\allbinary\logic\io\file\path\AbPathUtilOld::jclinit();

