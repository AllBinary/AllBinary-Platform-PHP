<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\configuration\user;

class UserEmailConfigurationMapping extends \java\lang\Object_ implements \org\allbinary\data\tables\TableMappingInterface {
    public $userEmailConfigurationInterface = null;
    public static $jci_UserEmailConfigurationMapping = false;

    public static function jclinit() {
        if (self::$jci_UserEmailConfigurationMapping) {
            return;
        }
        self::$jci_UserEmailConfigurationMapping = true;
    }

    public function initFields_UserEmailConfigurationMapping() {
        return $this;
    }
    public function jinit_UserEmailConfigurationMapping_1($userEmailConfigurationInterface) {
        $this->jinit_Object_0();
        $this->initFields_UserEmailConfigurationMapping();
        $this->userEmailConfigurationInterface = $userEmailConfigurationInterface;
        return $this;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        return $hashMap;
    }
    public function getKey_0() {
        return \org\allbinary\logic\communication\smtp\configuration\user\UserEmailConfigurationData::$NAME;
    }
    public function toVector_0() {
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $vector;
    }
}

\org\allbinary\logic\communication\smtp\configuration\user\UserEmailConfigurationMapping::jclinit();

