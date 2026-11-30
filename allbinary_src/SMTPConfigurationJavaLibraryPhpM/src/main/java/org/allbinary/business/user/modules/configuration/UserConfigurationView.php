<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\configuration;

class UserConfigurationView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $userConfigurationInterface = null;
    public static $jci_UserConfigurationView = false;

    public static function jclinit() {
        if (self::$jci_UserConfigurationView) {
            return;
        }
        self::$jci_UserConfigurationView = true;
    }

    public function initFields_UserConfigurationView() {
        return $this;
    }
    public function jinit_UserConfigurationView_1_Node($node) {
        $this->jinit_Object_0();
        $this->initFields_UserConfigurationView();
        $this->userConfigurationInterface = (new \org\allbinary\business\user\modules\configuration\UserConfiguration())->jinit_UserConfiguration_0();
        $childNodeList = $node->getChildNodes_0();
        $emailConfigurationNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\logic\communication\smtp\configuration\user\UserEmailConfigurationData::$NAME, $childNodeList);
        $userEmailConfigurationView = (new \org\allbinary\logic\communication\smtp\configuration\user\UserEmailConfigurationView())->jinit_UserEmailConfigurationView_1($emailConfigurationNode);
        $userEmailConfigurationInterface = $userEmailConfigurationView->getEmailConfigurationInterface_0();
        $this->userConfigurationInterface->setUserEmailConfigurationInterface_1($userEmailConfigurationInterface);
        $timeCreatedNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED, $childNodeList);
        $timeCreatedView = (new \org\allbinary\business\time\created\TimeCreatedView())->jinit_TimeCreatedView_1($timeCreatedNode);
        $this->userConfigurationInterface->setTimeCreated_1($timeCreatedView->getTimeCreated_0());
        $timeLastModifiedNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED, $childNodeList);
        $timeLastModifiedView = (new \org\allbinary\business\time\modified\TimeLastModifiedView())->jinit_TimeLastModifiedView_1($timeLastModifiedNode);
        $this->userConfigurationInterface->setTimeLastModified_1($timeLastModifiedView->getTimeLastModified_0());
        return $this;
    }
    public function jinit_UserConfigurationView_1_UserConfigurationInterface($userConfigurationInterface) {
        $this->jinit_Object_0();
        $this->initFields_UserConfigurationView();
        $this->userConfigurationInterface = $userConfigurationInterface;
        return $this;
    }
    public function getUserConfigurationInterface_0() {
        return $this->userConfigurationInterface;
    }
    public function toXmlNode_1($document) {
        $node = $document->createElement_1(\org\allbinary\business\user\modules\configuration\UserConfigurationData::$NAME);
        $userEmailConfigurationView = (new \org\allbinary\logic\communication\smtp\configuration\user\UserEmailConfigurationView())->jinit_UserEmailConfigurationView_1($this->userConfigurationInterface->getUserEmailConfigurationInterface_0());
        $node->appendChild_1($userEmailConfigurationView->toXmlNode_1($document));
        $timeCreatedView = (new \org\allbinary\business\time\created\TimeCreatedView())->jinit_TimeCreatedView_1($this->userConfigurationInterface->getTimeCreated_0());
        $node->appendChild_1($timeCreatedView->toXmlNode_1($document));
        $timeLastModifiedView = (new \org\allbinary\business\time\modified\TimeLastModifiedView())->jinit_TimeLastModifiedView_1($this->userConfigurationInterface->getTimeLastModified_0());
        $node->appendChild_1($timeLastModifiedView->toXmlNode_1($document));
        return $node;
    }
    public function jinit_UserConfigurationView_1($a1) {
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_UserConfigurationView_1_Node($a1);
        }
        if (\JR::isA($a1, 'UserConfigurationInterface')) {
            return $this->jinit_UserConfigurationView_1_UserConfigurationInterface($a1);
        }
        return $this->jinit_UserConfigurationView_1_Node($a1);
    }
}

\org\allbinary\business\user\modules\configuration\UserConfigurationView::jclinit();

