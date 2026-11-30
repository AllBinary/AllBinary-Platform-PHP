<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\configuration\user\event;

class UserEmailEventsConfigurationData extends \java\lang\Object_ {
    public static $jci_UserEmailEventsConfigurationData = false;
    public static $NAME = 'EMAIL_EVENTS_CONFIGURATION_NAME';

    public static function jclinit() {
        if (self::$jci_UserEmailEventsConfigurationData) {
            return;
        }
        self::$jci_UserEmailEventsConfigurationData = true;
    }

    public function initFields_UserEmailEventsConfigurationData() {
        return $this;
    }
    public function jinit_UserEmailEventsConfigurationData_0() {
        $this->jinit_Object_0();
        $this->initFields_UserEmailEventsConfigurationData();
        return $this;
    }
}

\org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventsConfigurationData::jclinit();

