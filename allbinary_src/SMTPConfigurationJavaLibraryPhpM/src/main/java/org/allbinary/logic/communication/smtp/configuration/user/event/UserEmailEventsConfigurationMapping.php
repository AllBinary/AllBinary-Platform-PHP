<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\configuration\user\event;

class UserEmailEventsConfigurationMapping extends \java\lang\Object_ implements \org\allbinary\data\tables\TableMappingInterface {
    public $userEmailEventsConfigurationInterface = null;
    public static $jci_UserEmailEventsConfigurationMapping = false;

    public static function jclinit() {
        if (self::$jci_UserEmailEventsConfigurationMapping) {
            return;
        }
        self::$jci_UserEmailEventsConfigurationMapping = true;
    }

    public function initFields_UserEmailEventsConfigurationMapping() {
        return $this;
    }
    public function jinit_UserEmailEventsConfigurationMapping_1($userEmailEventsConfigurationInterface) {
        $this->jinit_Object_0();
        $this->initFields_UserEmailEventsConfigurationMapping();
        $this->userEmailEventsConfigurationInterface = $userEmailEventsConfigurationInterface;
        return $this;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        return $hashMap;
    }
    public function getKey_0() {
        return \org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventsConfigurationData::$NAME;
    }
    public function toVector_0() {
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $vector;
    }
}

\org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventsConfigurationMapping::jclinit();

