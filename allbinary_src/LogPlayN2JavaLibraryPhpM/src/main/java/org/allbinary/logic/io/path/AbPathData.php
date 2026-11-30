<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\path;

class AbPathData extends \java\lang\Object_ {
    public $EXTENSION_SEP = null;
    public $SEPARATORCHAR = 0;
    public $SEPARATOR = null;
    public static $jci_AbPathData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AbPathData) {
            return;
        }
        self::$jci_AbPathData = true;
        self::$instance = (new \org\allbinary\logic\io\path\AbPathData())->jinit_AbPathData_0();
    }

    public function initFields_AbPathData() {
        $this->EXTENSION_SEP = \org\allbinary\string\CommonSeps::getInstance_0()->PERIOD;
        $this->SEPARATORCHAR = 47;
        $this->SEPARATOR = \org\allbinary\string\CommonSeps::getInstance_0()->FORWARD_SLASH;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AbPathData_0() {
        $this->jinit_Object_0();
        $this->initFields_AbPathData();
        return $this;
    }
    public function getExtensionIndex_1($filePath) {
        $indexOfFileExtensionDelmiter = \JS::lastIndexOf_1($filePath, $this->EXTENSION_SEP);
        $indexOfLatDelimiter = \JS::lastIndexOf_1($filePath, $this->SEPARATORCHAR);
        if (($indexOfFileExtensionDelmiter < 0)) {
            return -1;
        }
        if (($indexOfFileExtensionDelmiter < $indexOfLatDelimiter)) {
            return -1;
        }
        return $indexOfFileExtensionDelmiter;
    }
    public function getExtensionWithDot_1($filePath) {
        $indexOfFileExtensionDelmiter = $this->getExtensionIndex_1($filePath);
        $extension = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        if (($indexOfFileExtensionDelmiter >= 0)) {
            $extension = \JS::substring_1($filePath, $indexOfFileExtensionDelmiter);
        }
        return $extension;
    }
    public function getExtension_1($filePath) {
        $indexOfFileExtensionDelmiter = $this->getExtensionIndex_1($filePath);
        $extension = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        if (($indexOfFileExtensionDelmiter >= 0)) {
            $extension = \JS::substring_1($filePath, \JR::i32($indexOfFileExtensionDelmiter + 1));
        }
        return $extension;
    }
    public function getNameFromPath_1($path) {
        $endIndex = \JS::lastIndexOf_1($path, $this->SEPARATORCHAR);
        if (($endIndex < 0)) {
            $endIndex = \JS::lastIndexOf_1($path, \org\allbinary\logic\io\file\FilePathData::getInstance_0()->SEPARATORCHAR);
        }
        if (($endIndex < 0)) {
            return $path;
        }
        if ((\JS::length_0($path) == \JR::i32($endIndex + 1))) {
            $categoryName = \JS::substring_2($path, 0, $endIndex);
            return $this->getNameFromPath_1($categoryName);
        } else {
            $categoryName = \JS::substring_1($path, \JR::i32($endIndex + 1));
            return $categoryName;
        }
    }
    public function removeNameFromPath_1($path) {
        $endIndex = \JS::lastIndexOf_1($path, $this->SEPARATORCHAR);
        if (($endIndex < 0)) {
            $endIndex = \JS::lastIndexOf_1($path, \org\allbinary\logic\io\file\FilePathData::getInstance_0()->SEPARATORCHAR);
        }
        if (($endIndex < 0)) {
            return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        }
        if ((\JS::length_0($path) == \JR::i32($endIndex + 1))) {
            return $this->removeNameFromPath_1(\JS::substring_2($path, 0, \JR::i32($endIndex - 1)));
        } else {
            $pathWithoutName = \JS::substring_2($path, 0, $endIndex);
            return $pathWithoutName;
        }
    }
}

\org\allbinary\logic\io\path\AbPathData::jclinit();

