<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic\configuration\profile;

class GenericProfile extends \java\lang\Object_ {
    public $logUtil = null;
    public $name = null;
    public $vector = null;
    public $genericProfileActions = null;
    public static $jci_GenericProfile = false;

    public static function jclinit() {
        if (self::$jci_GenericProfile) {
            return;
        }
        self::$jci_GenericProfile = true;
    }

    public function initFields_GenericProfile() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GenericProfile_1_Node($node) {
        $this->jinit_Object_0();
        $this->initFields_GenericProfile();
        $this->setName_1(\org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($node));
        $this->vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $nodeList = $node->getChildNodes_0();
        $this->logUtil->putF_3(((('Name: ' . \JR::s($this->getName_0())) . ' Child Nodes: ') . \JR::str($nodeList->getLength_0())), $this, 'Contructor');
        $index = 0;
        for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
            $profileNode = $nodeList->item_1($index);
            if ((\JV::compareTo_1($profileNode->getNodeName_0(), \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileDataWorkerData::$NAME) == 0)) {
                $genericProfileDataWorkerType = \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileDataWorkerType::getInstance_1($profileNode);
                $this->logUtil->putF_3(('Adding GenericProfileDataWorkerType: ' . \JR::s($genericProfileDataWorkerType->toString_0())), $this, 'Contructor');
                $this->vector->add_1($genericProfileDataWorkerType);
            }
        }
        return $this;
    }
    public function jinit_GenericProfile_1_String($name) {
        $this->jinit_Object_0();
        $this->initFields_GenericProfile();
        $this->setName_1($name);
        $this->vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function getGenericProfileDataWorkerTypeVector_0() {
        return $this->vector;
    }
    public function add_1($genericProfileDataWorkerType) {
        if ((!$this->vector->contains_1($genericProfileDataWorkerType))) {
            $this->vector->add_1($genericProfileDataWorkerType);
        }
    }
    public function remove_1($genericProfileDataWorkerType) {
        $this->vector->remove_1($genericProfileDataWorkerType);
    }
    public function toXmlNode_1($document) {
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createTextNode_3($document, \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileData::$NAME, $this->name);
        $size = $this->vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $genericProfileDataWorkerType = $this->vector->get_1($index);
            $node->appendChild_1($genericProfileDataWorkerType->toXmlNode_1($document));
        }
        return $node;
    }
    public function getName_0() {
        return $this->name;
    }
    public function setName_1($name) {
        $this->name = $name;
    }
    public function getGenericProfileActions_0() {
        return $this->genericProfileActions;
    }
    public function setGenericProfileActions_1($genericProfileActions) {
        $this->genericProfileActions = $genericProfileActions;
    }
    public function jinit_GenericProfile_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->jinit_GenericProfile_1_String($a1);
        }
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_GenericProfile_1_Node($a1);
        }
        return $this->jinit_GenericProfile_1_String($a1);
    }
}

\org\allbinary\input\automation\module\generic\configuration\profile\GenericProfile::jclinit();

