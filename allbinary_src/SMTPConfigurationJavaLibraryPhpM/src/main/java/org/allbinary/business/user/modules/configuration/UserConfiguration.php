<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\configuration;

class UserConfiguration extends \java\lang\Object_ implements \org\allbinary\business\user\modules\configuration\UserConfigurationInterface {
    public $userEmailConfigurationInterface = null;
    public $timeCreated = null;
    public $timeLastModified = null;
    public static $jci_UserConfiguration = false;

    public static function jclinit() {
        if (self::$jci_UserConfiguration) {
            return;
        }
        self::$jci_UserConfiguration = true;
    }

    public function initFields_UserConfiguration() {
        return $this;
    }
    public function jinit_UserConfiguration_0() {
        $this->jinit_Object_0();
        $this->initFields_UserConfiguration();
        $this->userEmailConfigurationInterface = (new \org\allbinary\logic\communication\smtp\configuration\user\UserEmailConfiguration())->jinit_UserEmailConfiguration_0();
        $this->timeCreated = (new \org\allbinary\business\time\created\TimeCreated())->jinit_TimeCreated_1(0);
        $this->timeLastModified = (new \org\allbinary\business\time\modified\TimeLastModified())->jinit_TimeLastModified_1(0);
        return $this;
    }
    public function jinit_UserConfiguration_1($hashMap) {
        $this->jinit_Object_0();
        $this->initFields_UserConfiguration();
        $this->userEmailConfigurationInterface = (new \org\allbinary\logic\communication\smtp\configuration\user\UserEmailConfiguration())->jinit_UserEmailConfiguration_1($hashMap);
        $this->timeCreated = (new \org\allbinary\business\time\created\TimeCreated())->jinit_TimeCreated_1($hashMap->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED));
        $this->timeLastModified = (new \org\allbinary\business\time\modified\TimeLastModified())->jinit_TimeLastModified_1($hashMap->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED));
        return $this;
    }
    public function getUserEmailConfigurationInterface_0() {
        return $this->userEmailConfigurationInterface;
    }
    public function setUserEmailConfigurationInterface_1($userEmailConfigurationInterface) {
        $this->userEmailConfigurationInterface = $userEmailConfigurationInterface;
    }
    public function getTimeCreated_0() {
        return $this->timeCreated;
    }
    public function getTimeLastModified_0() {
        return $this->timeLastModified;
    }
    public function setTimeCreated_1($timeCreated) {
        $this->timeCreated = $timeCreated;
    }
    public function setTimeLastModified_1($timeLastModified) {
        $this->timeLastModified = $timeLastModified;
    }
}

\org\allbinary\business\user\modules\configuration\UserConfiguration::jclinit();

