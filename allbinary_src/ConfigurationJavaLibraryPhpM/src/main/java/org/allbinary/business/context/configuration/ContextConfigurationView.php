<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\configuration;

class ContextConfigurationView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $contextConfigurationInterface = null;
    public static $jci_ContextConfigurationView = false;

    public static function jclinit() {
        if (self::$jci_ContextConfigurationView) {
            return;
        }
        self::$jci_ContextConfigurationView = true;
    }

    public function initFields_ContextConfigurationView() {
        return $this;
    }
    public function jinit_ContextConfigurationView_1_Node($node) {
        $this->jinit_Object_0();
        $this->initFields_ContextConfigurationView();
        $childNodeList = $node->getChildNodes_0();
        $this->contextConfigurationInterface = (new \org\allbinary\business\context\configuration\ContextConfiguration())->jinit_ContextConfiguration_0();
        $emailConfigurationNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfigurationData::$NAME, $childNodeList);
        $emailServerConfigurationView = (new \org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfigurationView())->jinit_EmailServerConfigurationView_1($emailConfigurationNode);
        $this->contextConfigurationInterface->setEmailServerConfigurationInterface_1($emailServerConfigurationView->getEmailConfigurationInterface_0());
        return $this;
    }
    public function jinit_ContextConfigurationView_1_ContextConfigurationInterface($contextConfigurationInterface) {
        $this->jinit_Object_0();
        $this->initFields_ContextConfigurationView();
        $this->contextConfigurationInterface = $contextConfigurationInterface;
        return $this;
    }
    public function getContextConfigurationInterface_0() {
        return $this->contextConfigurationInterface;
    }
    public function toXmlNode_1($document) {
        $node = $document->createElement_1(\org\allbinary\business\context\configuration\ContextConfigurationData::getInstance_0()->NAME);
        $emailServerConfigurationView = (new \org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfigurationView())->jinit_EmailServerConfigurationView_1($this->getContextConfigurationInterface_0()->getEmailServerConfigurationInterface_0());
        $node->appendChild_1($emailServerConfigurationView->toXmlNode_1($document));
        return $node;
    }
    public function jinit_ContextConfigurationView_1($a1) {
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_ContextConfigurationView_1_Node($a1);
        }
        if (\JR::isA($a1, 'ContextConfigurationInterface')) {
            return $this->jinit_ContextConfigurationView_1_ContextConfigurationInterface($a1);
        }
        return $this->jinit_ContextConfigurationView_1_Node($a1);
    }
}

\org\allbinary\business\context\configuration\ContextConfigurationView::jclinit();

