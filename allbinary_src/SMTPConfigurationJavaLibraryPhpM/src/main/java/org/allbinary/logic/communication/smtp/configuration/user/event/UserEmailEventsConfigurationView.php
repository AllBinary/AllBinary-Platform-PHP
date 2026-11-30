<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\configuration\user\event;

class UserEmailEventsConfigurationView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $userEmailEventsConfigurationInterface = null;
    public static $jci_UserEmailEventsConfigurationView = false;

    public static function jclinit() {
        if (self::$jci_UserEmailEventsConfigurationView) {
            return;
        }
        self::$jci_UserEmailEventsConfigurationView = true;
    }

    public function initFields_UserEmailEventsConfigurationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_UserEmailEventsConfigurationView_1_Node($node) {
        $this->jinit_Object_0();
        $this->initFields_UserEmailEventsConfigurationView();
        $this->userEmailEventsConfigurationInterface = (new \org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventsConfiguration())->jinit_UserEmailEventsConfiguration_0();
        $childNodeList = $node->getChildNodes_0();
        $emailEventConfigurationNodeVector = \org\allbinary\data\tree\dom\DomSearchHelper::getAllNodesNoThrow_2(\org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventConfigurationData::$NAME, $childNodeList);
        $size = $emailEventConfigurationNodeVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $userEmailConfigurationNode = $emailEventConfigurationNodeVector->get_1($index);
            $userEmailEventConfigurationView = (new \org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventConfigurationView())->jinit_UserEmailEventConfigurationView_1($userEmailConfigurationNode);
            $this->userEmailEventsConfigurationInterface->addUserEmailEventConfiguration_1($userEmailEventConfigurationView->getUserEmailEventConfigurationInterface_0());
        }
        return $this;
    }
    public function jinit_UserEmailEventsConfigurationView_1_UserEmailEventsConfigurationInterface($userEmailEventsConfigurationInterface) {
        $this->jinit_Object_0();
        $this->initFields_UserEmailEventsConfigurationView();
        $this->userEmailEventsConfigurationInterface = $userEmailEventsConfigurationInterface;
        return $this;
    }
    public function getUserEmailEventsConfigurationInterface_0() {
        return $this->userEmailEventsConfigurationInterface;
    }
    public function toXmlNode_1($document) {
        $userEmailConfigurationMapping = (new \org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventsConfigurationMapping())->jinit_UserEmailEventsConfigurationMapping_1($this->userEmailEventsConfigurationInterface);
        $node = $document->createElement_1(\org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventsConfigurationData::$NAME);
        $emailEventHashMap = $this->getUserEmailEventsConfigurationInterface_0()->getEventConfigurationHashMap_0();
        $set = $emailEventHashMap->keySet_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $this->logUtil->putF_3(('Number Of Email Events Specified in file: ' . ($set->size_0())), $this, $this->commonStrings->CONSTRUCTOR);
        }
        $eventNameArray = $set->toArray_0();
        $size = \count($eventNameArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $eventName = $eventNameArray[$index];
            $userEmailEventsConfigurationInterface = $emailEventHashMap->get_1($eventName);
            $userEmailEventConfigurationView = (new \org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventConfigurationView())->jinit_UserEmailEventConfigurationView_1($userEmailEventsConfigurationInterface);
            $node->appendChild_1($userEmailEventConfigurationView->toXmlNode_1($document));
        }
        return $node;
    }
    public function jinit_UserEmailEventsConfigurationView_1($a1) {
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_UserEmailEventsConfigurationView_1_Node($a1);
        }
        if (\JR::isA($a1, 'UserEmailEventsConfigurationInterface')) {
            return $this->jinit_UserEmailEventsConfigurationView_1_UserEmailEventsConfigurationInterface($a1);
        }
        return $this->jinit_UserEmailEventsConfigurationView_1_Node($a1);
    }
}

\org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventsConfigurationView::jclinit();

