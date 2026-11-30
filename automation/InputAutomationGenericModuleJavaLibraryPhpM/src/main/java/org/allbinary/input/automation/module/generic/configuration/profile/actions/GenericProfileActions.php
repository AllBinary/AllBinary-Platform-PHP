<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic\configuration\profile\actions;

class GenericProfileActions extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface, \org\allbinary\data\tree\dom\document\mapping\DomDocumentMappingInterface {
    public $logUtil = null;
    public $commonFileStrings = null;
    public $name = null;
    public $genericProfileActionsJPanel = null;
    public $actionsDefaultListModelHelper = null;
    public $hashMap = null;
    public static $jci_GenericProfileActions = false;
    public static $DEFAULT_PROFILE_ACTIONS_PATH = null;

    public static function jclinit() {
        if (self::$jci_GenericProfileActions) {
            return;
        }
        self::$jci_GenericProfileActions = true;
        self::$DEFAULT_PROFILE_ACTIONS_PATH = (\JR::s(\org\allbinary\input\automation\module\generic\configuration\profile\GenericProfiles::$DEFAULT_PROFILES_PATH) . 'actions/');
    }

    public function initFields_GenericProfileActions() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonFileStrings = \org\allbinary\logic\io\file\CommonDataFileStrings::getInstance_0();
        return $this;
    }
    public function jinit_GenericProfileActions_2($genericProfileActionsJPanel, $name) {
        $this->jinit_Object_0();
        $this->initFields_GenericProfileActions();
        $this->setName_1($name);
        $this->init_1($genericProfileActionsJPanel);
        $this->load_0();
        return $this;
    }
    public function jinit_GenericProfileActions_3_GenericProfileActionsJPanel_AbPath_String($genericProfileActionsJPanel, $abPath, $name) {
        $this->jinit_Object_0();
        $this->initFields_GenericProfileActions();
        $this->setName_1($name);
        $this->init_1($genericProfileActionsJPanel);
        $this->load_0();
        return $this;
    }
    public function jinit_GenericProfileActions_3_GenericProfileActionsJPanel_FileInputStream_String($genericProfileActionsJPanel, $fileInputStream, $name) {
        $this->jinit_Object_0();
        $this->initFields_GenericProfileActions();
        $this->setName_1($name);
        $this->init_1($genericProfileActionsJPanel);
        $this->fileInit_1($fileInputStream);
        return $this;
    }
    public function init_1($genericProfileActionsJPanel) {
        $this->setGenericProfileActionsJPanel_1($genericProfileActionsJPanel);
        $this->actionsDefaultListModelHelper = (new \org\allbinary\input\automation\module\DefaultListModelHelper())->jinit_DefaultListModelHelper_0();
        $this->setHashMap_1((new \java\util\HashMap())->jinit_HashMap_0());
    }
    public function save_0() {
        $idFile = (new \java\io\FileOutputStream())->jinit_FileOutputStream_1(((\JR::s(self::$DEFAULT_PROFILE_ACTIONS_PATH) . \JR::s($this->getName_0())) . \JR::s($this->commonFileStrings->_XML)));
        $idOutData = (new \java\io\DataOutputStream())->jinit_DataOutputStream_1($idFile);
        $idOutData->writeBytes_1(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($this->toXmlDoc_0()));
    }
    public function getFile_1($name) {
        $fileName = ((\JR::s(self::$DEFAULT_PROFILE_ACTIONS_PATH) . \JR::s($name)) . \JR::s($this->commonFileStrings->_XML));
        return (new \java\io\File())->jinit_File_1($fileName);
    }
    public function load_0() {
        $file = $this->getFile_1($this->getName_0());
        if ($file->isFile_0()) {
            $idFile = (new \java\io\FileInputStream())->jinit_FileInputStream_1($file);
            $this->fileInit_1($idFile);
        } else {
            $this->logUtil->putF_3(('No Profile: ' . \JR::str($file->getAbsolutePath_0())), $this, 'Contructor');
        }
    }
    public function fileInit_1($fileInputStream) {
        $bytes = \JR::newArray(100000, 0);
        $length = $fileInputStream->read_1($bytes);
        $data = \JR::newString($bytes);
        $endIndex = \JS::lastIndexOf_1($data, 62);
        $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1(\JS::substring_2($data, 0, \JR::i32($endIndex + 1)));
        $nameNodeList = $document->getElementsByTagName_1(\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionsData::$NAME);
        $this->logUtil->putF_3(('Number Of Profiles Specified: ' . \JR::str($nameNodeList->getLength_0())), $this, 'Contructor');
        $index = 0;
        for (; ($index < $nameNodeList->getLength_0()); $index = \JR::i32($index + 1)) {
            $node = $nameNodeList->item_1($index);
            $nodeList = $node->getChildNodes_0();
            if (($nodeList !== null)) {
                $this->initActions_1($nodeList);
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((\JR::s(\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionData::$NAME) . ' Name Node Node Children')));
            }
        }
        $this->logUtil->putF_3((('Loaded: ' . ($this->getHashMap_0()->size_0())) . ' Configuration Profile Action(s)'), $this, 'Contructor');
        $this->getDefaultListModelHelper_0()->initDefaultModelList_0();
    }
    public function initActions_1($nodeList) {
        $index = 0;
        for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
            $actionNode = $nodeList->item_1($index);
            if (($actionNode !== null)) {
                $genericConfigurationProfileAction = (new \org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileAction())->jinit_GenericProfileAction_2($this->getGenericProfileActionsJPanel_0()->getGenericProfileActionJPanel_0(), $actionNode);
                $this->getHashMap_0()->put_2($genericConfigurationProfileAction->getName_0(), $genericConfigurationProfileAction);
                $this->getDefaultListModelHelper_0()->add_1($genericConfigurationProfileAction->getName_0());
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((\JR::s(\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionData::$NAME) . ' Node Null')));
            }
        }
    }
    public function getDefaultListModelHelper_0() {
        return $this->actionsDefaultListModelHelper;
    }
    public function getAction_1($string) {
        return $this->getHashMap_0()->get_1($string);
    }
    public function add_1($name) {
        $genericProfileAction = (new \org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileAction())->jinit_GenericProfileAction_1($name);
        $this->getHashMap_0()->put_2($genericProfileAction->getName_0(), $genericProfileAction);
        $this->getDefaultListModelHelper_0()->add_1($genericProfileAction->getName_0());
        $this->getDefaultListModelHelper_0()->initDefaultModelList_0();
        $this->save_0();
    }
    public function remove_1($name) {
        $this->getHashMap_0()->remove_1($name);
        $this->getDefaultListModelHelper_0()->remove_1($name);
        $this->getDefaultListModelHelper_0()->initDefaultModelList_0();
        $this->save_0();
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $this->logUtil->putF_3(('HashMap: ' . \JR::s($hashMap->toString_0())), $this, 'toHashMap()');
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $node = $document->createElement_1(\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionsData::$NAME);
        $set = $this->getHashMap_0()->keySet_0();
        $actionNameArray = $set->toArray_0();
        $size = \count($actionNameArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextActionName = $actionNameArray[$index];
            $nextGenericProfileAction = $this->getAction_1($nextActionName);
            $node->appendChild_1($nextGenericProfileAction->toXmlNode_1($document));
        }
        return $node;
    }
    public function toXmlDoc_0() {
        $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_0();
        $node = $this->toXmlNode_1($document);
        $document->appendChild_1($node);
        return $document;
    }
    public function getGenericProfileActionsJPanel_0() {
        return $this->genericProfileActionsJPanel;
    }
    public function setGenericProfileActionsJPanel_1($genericProfileActionsJPanel) {
        $this->genericProfileActionsJPanel = $genericProfileActionsJPanel;
    }
    public function getHashMap_0() {
        return $this->hashMap;
    }
    public function setHashMap_1($hashMap) {
        $this->hashMap = $hashMap;
    }
    public function getName_0() {
        return $this->name;
    }
    public function setName_1($name) {
        $this->name = $name;
    }
    public function jinit_GenericProfileActions_3($a1, $a2, $a3) {
        if (\JR::isA($a1, 'GenericProfileActionsJPanel') && \JR::isA($a2, 'AbPath') && \JR::isStr($a3)) {
            return $this->jinit_GenericProfileActions_3_GenericProfileActionsJPanel_AbPath_String($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'GenericProfileActionsJPanel') && \JR::isA($a2, 'FileInputStream') && \JR::isStr($a3)) {
            return $this->jinit_GenericProfileActions_3_GenericProfileActionsJPanel_FileInputStream_String($a1, $a2, $a3);
        }
        return $this->jinit_GenericProfileActions_3_GenericProfileActionsJPanel_AbPath_String($a1, $a2, $a3);
    }
}

\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActions::jclinit();

