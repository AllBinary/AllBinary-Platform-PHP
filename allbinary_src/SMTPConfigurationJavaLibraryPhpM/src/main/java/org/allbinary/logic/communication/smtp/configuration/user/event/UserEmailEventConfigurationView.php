<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\configuration\user\event;

class UserEmailEventConfigurationView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $userEmailEventConfigurationInterface = null;
    public static $jci_UserEmailEventConfigurationView = false;

    public static function jclinit() {
        if (self::$jci_UserEmailEventConfigurationView) {
            return;
        }
        self::$jci_UserEmailEventConfigurationView = true;
    }

    public function initFields_UserEmailEventConfigurationView() {
        return $this;
    }
    public function jinit_UserEmailEventConfigurationView_1_Node($node) {
        $this->jinit_Object_0();
        $this->initFields_UserEmailEventConfigurationView();
        $childNodeList = $node->getChildNodes_0();
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $name = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_2(\org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventConfigurationData::$NAME, $childNodeList);
        $hashMap->put_2(\org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventConfigurationData::$NAME, $name);
        $eventListenerClassPath = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_2(\org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventConfigurationData::$LISTENER_CLASSPATH, $childNodeList);
        $hashMap->put_2(\org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventConfigurationData::$LISTENER_CLASSPATH, $eventListenerClassPath);
        $this->setUserEmailEventConfigurationInterface_1((new \org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventConfiguration())->jinit_UserEmailEventConfiguration_1($hashMap));
        return $this;
    }
    public function jinit_UserEmailEventConfigurationView_1_UserEmailEventConfigurationInterface($userEmailEventConfigurationInterface) {
        $this->jinit_Object_0();
        $this->initFields_UserEmailEventConfigurationView();
        $this->setUserEmailEventConfigurationInterface_1($userEmailEventConfigurationInterface);
        return $this;
    }
    public function toXmlNode_1($document) {
        $userEmailEventConfigurationMapping = (new \org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventConfigurationMapping())->jinit_UserEmailEventConfigurationMapping_1($this->getUserEmailEventConfigurationInterface_0());
        $hashMap = $userEmailEventConfigurationMapping->toHashMap_0();
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventConfigurationData::$NAME, $hashMap);
        return $node;
    }
    public function getUserEmailEventConfigurationInterface_0() {
        return $this->userEmailEventConfigurationInterface;
    }
    public function setUserEmailEventConfigurationInterface_1($userEmailEventConfigurationInterface) {
        $this->userEmailEventConfigurationInterface = $userEmailEventConfigurationInterface;
    }
    public function jinit_UserEmailEventConfigurationView_1($a1) {
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_UserEmailEventConfigurationView_1_Node($a1);
        }
        if (\JR::isA($a1, 'UserEmailEventConfigurationInterface')) {
            return $this->jinit_UserEmailEventConfigurationView_1_UserEmailEventConfigurationInterface($a1);
        }
        return $this->jinit_UserEmailEventConfigurationView_1_Node($a1);
    }
}

\org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventConfigurationView::jclinit();

