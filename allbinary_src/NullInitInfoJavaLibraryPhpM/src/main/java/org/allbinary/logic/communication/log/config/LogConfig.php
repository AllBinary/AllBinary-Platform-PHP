<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log\config;

class LogConfig extends \java\lang\Object_ {
    public $isEnabled = false;
    public $name = null;
    public $description = null;
    public $path = null;
    public $fileName = null;
    public static $jci_LogConfig = false;

    public static function jclinit() {
        if (self::$jci_LogConfig) {
            return;
        }
        self::$jci_LogConfig = true;
    }

    public function initFields_LogConfig() {
        return $this;
    }
    public function jinit_LogConfig_4($aName, $aDescription, $aPath, $aFileName) {
        $this->jinit_Object_0();
        $this->initFields_LogConfig();
        $this->isEnabled = false;
        $this->name = $aName;
        $this->description = $aDescription;
        $this->path = $aPath;
        $this->fileName = $aFileName;
        return $this;
    }
    public function jinit_LogConfig_1($node) {
        $this->jinit_Object_0();
        $this->initFields_LogConfig();
        $enabledValueNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\entry\EntryData::getInstance_0()->ENABLE, $node->getChildNodes_0());
        $isEnabledString = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($enabledValueNode);
        $this->isEnabled = \org\allbinary\logic\java\bool\BooleanUtil::getInstance_0()->getFromString_1($isEnabledString);
        $logConfigData = \org\allbinary\logic\communication\log\config\LogConfigData::getInstance_0();
        $nameValueNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2($logConfigData->NAME, $node->getChildNodes_0());
        $this->name = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($nameValueNode);
        $descriptionValueNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2($logConfigData->DESCRIPTION, $node->getChildNodes_0());
        $this->description = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($descriptionValueNode);
        $fileValueNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2($logConfigData->FILE, $node->getChildNodes_0());
        $this->fileName = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($fileValueNode);
        return $this;
    }
    public function getName_0() {
        return $this->name;
    }
    public function isEnabled_0() {
        return $this->isEnabled;
    }
    public function enable_0() {
        $this->isEnabled = true;
    }
    public function disable_0() {
        $this->isEnabled = false;
    }
    public function getDescription_0() {
        return $this->description;
    }
    public function getFileName_0() {
        return $this->fileName;
    }
    public function setName_1($value) {
        $this->name = $value;
    }
    public function setDescription_1($value) {
        $this->description = $value;
    }
    public function setPath_1($value) {
        $this->path = $value;
    }
    public function setFileName_1($value) {
        $this->fileName = $value;
    }
    public function getTypeVector_0() {
        $logKeyVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $logKeyVector;
    }
}

\org\allbinary\logic\communication\log\config\LogConfig::jclinit();

