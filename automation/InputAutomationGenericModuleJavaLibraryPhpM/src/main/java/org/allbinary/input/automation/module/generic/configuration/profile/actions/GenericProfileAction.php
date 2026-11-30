<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic\configuration\profile\actions;

class GenericProfileAction extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $name = null;
    public $genericProfileActionScript = null;
    public $genericProfileActionJPanel = null;
    public static $jci_GenericProfileAction = false;

    public static function jclinit() {
        if (self::$jci_GenericProfileAction) {
            return;
        }
        self::$jci_GenericProfileAction = true;
    }

    public function initFields_GenericProfileAction() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GenericProfileAction_2($genericProfileActionJPanel, $node) {
        $this->jinit_Object_0();
        $this->initFields_GenericProfileAction();
        $actionNameNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionData::$NAME, $node->getChildNodes_0());
        if (($actionNameNode !== null)) {
            $this->name = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($actionNameNode);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Profile Action Name Node Null'));
        }
        $this->setGenericProfileActionScript_1((new \org\allbinary\input\automation\module\generic\configuration\profile\actions\script\GenericProfileActionScript())->jinit_GenericProfileActionScript_2($this->genericProfileActionJPanel, $node));
        return $this;
    }
    public function jinit_GenericProfileAction_1($name) {
        $this->jinit_Object_0();
        $this->initFields_GenericProfileAction();
        $this->name = $name;
        $this->setGenericProfileActionScript_1((new \org\allbinary\input\automation\module\generic\configuration\profile\actions\script\GenericProfileActionScript())->jinit_GenericProfileActionScript_1($this->genericProfileActionJPanel));
        return $this;
    }
    public function getName_0() {
        return $this->name;
    }
    public function setName_1($name) {
        $this->name = $name;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionData::$NAME, $this->name);
        $this->logUtil->putF_3(('HashMap: ' . \JR::s($hashMap->toString_0())), $this, 'toHashMap()');
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNodeWithValueNodes_3($document, \org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionData::$NAME, $this->toHashMap_0());
        $node->appendChild_1($this->getGenericProfileActionScript_0()->toXmlNode_1($document));
        return $node;
    }
    public function getGenericProfileActionScript_0() {
        return $this->genericProfileActionScript;
    }
    public function setGenericProfileActionScript_1($genericProfileActionScript) {
        $this->genericProfileActionScript = $genericProfileActionScript;
    }
}

\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileAction::jclinit();

