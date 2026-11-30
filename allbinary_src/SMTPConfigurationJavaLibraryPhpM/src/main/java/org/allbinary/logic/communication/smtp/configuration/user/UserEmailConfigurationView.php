<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\configuration\user;

class UserEmailConfigurationView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $userEmailConfigurationInterface = null;
    public static $jci_UserEmailConfigurationView = false;

    public static function jclinit() {
        if (self::$jci_UserEmailConfigurationView) {
            return;
        }
        self::$jci_UserEmailConfigurationView = true;
    }

    public function initFields_UserEmailConfigurationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_UserEmailConfigurationView_1_Node($node) {
        $this->jinit_Object_0();
        $this->initFields_UserEmailConfigurationView();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $this->logUtil->putF_3($this->commonStrings->CONSTRUCTOR, $this, $this->commonStrings->CONSTRUCTOR);
        }
        $this->userEmailConfigurationInterface = (new \org\allbinary\logic\communication\smtp\configuration\user\UserEmailConfiguration())->jinit_UserEmailConfiguration_0();
        $childNodeList = $node->getChildNodes_0();
        $userEmailEventsConfigurationNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNodeNoThrow_2(\org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventsConfigurationData::$NAME, $childNodeList);
        $userEmailEventsConfigurationView = (new \org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventsConfigurationView())->jinit_UserEmailEventsConfigurationView_1($userEmailEventsConfigurationNode);
        $this->userEmailConfigurationInterface->setUserEmailEventsConfigurationInterface_1($userEmailEventsConfigurationView->getUserEmailEventsConfigurationInterface_0());
        return $this;
    }
    public function jinit_UserEmailConfigurationView_1_UserEmailConfigurationInterface($userEmailConfigurationInterface) {
        $this->jinit_Object_0();
        $this->initFields_UserEmailConfigurationView();
        $this->userEmailConfigurationInterface = $userEmailConfigurationInterface;
        return $this;
    }
    public function getEmailConfigurationInterface_0() {
        return $this->userEmailConfigurationInterface;
    }
    public function toXmlNode_1($document) {
        $emailConfigurationMapping = (new \org\allbinary\logic\communication\smtp\configuration\user\UserEmailConfigurationMapping())->jinit_UserEmailConfigurationMapping_1($this->userEmailConfigurationInterface);
        $hashMap = $emailConfigurationMapping->toHashMap_0();
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\communication\smtp\configuration\user\UserEmailConfigurationData::$NAME, $hashMap);
        $userEmailConfigurationInterface = $this->getEmailConfigurationInterface_0();
        $userEmailEventsConfigurationInterface = $userEmailConfigurationInterface->getUserEmailEventsConfigurationInterface_0();
        $userEmailEventsConfigurationView = (new \org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventsConfigurationView())->jinit_UserEmailEventsConfigurationView_1($userEmailEventsConfigurationInterface);
        $node->appendChild_1($userEmailEventsConfigurationView->toXmlNode_1($document));
        return $node;
    }
    public function jinit_UserEmailConfigurationView_1($a1) {
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_UserEmailConfigurationView_1_Node($a1);
        }
        if (\JR::isA($a1, 'UserEmailConfigurationInterface')) {
            return $this->jinit_UserEmailConfigurationView_1_UserEmailConfigurationInterface($a1);
        }
        return $this->jinit_UserEmailConfigurationView_1_Node($a1);
    }
}

\org\allbinary\logic\communication\smtp\configuration\user\UserEmailConfigurationView::jclinit();

