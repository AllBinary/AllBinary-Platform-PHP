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
    public function getDoc_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getWebappPath_0());
        $stringBuffer->append_1(\org\allbinary\globals\PATH_GLOBALS::getInstance_0()->INIT_PATH);
        $stringBuffer->append_1($this->getFileName_0());
        $file = \org\allbinary\logic\io\file\AbFile::createAbFile_1($stringBuffer->toString_0());
        $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1((new \org\allbinary\logic\io\AbFileLocalInputStream())->jinit_AbFileLocalInputStream_1($file));
        return $document;
    }
    public function getTypeVector_0() {
        $logKeyVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $document = $this->getDoc_0();
        $logConfigTypesNodeList = $document->getElementsByTagName_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypesData::getInstance_0()->NAME);
        $logConfigTypesNode = $logConfigTypesNodeList->item_1(0);
        $logConfigTypeNodeVector = \org\allbinary\data\tree\dom\DomSearchHelper::getAllNodes_2(\org\allbinary\logic\communication\log\config\type\LogConfigTypeData::getInstance_0()->NAME, $logConfigTypesNode->getChildNodes_0());
        $size = $logConfigTypeNodeVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $node = $logConfigTypeNodeVector->get_1($i);
            $logType = \org\allbinary\logic\communication\log\config\type\LogConfigTypes::getInstance_1($node);
            $logKeyVector->add_1($logType);
        }
        return $logKeyVector;
    }
}

\org\allbinary\logic\communication\log\config\LogConfig::jclinit();

