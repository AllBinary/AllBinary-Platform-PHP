<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\configuration\user\event;

class UserEmailEventConfigurationData extends \java\lang\Object_ {
    public static $jci_UserEmailEventConfigurationData = false;
    public static $NAME = 'EMAIL_EVENT_CONFIGURATION_NAME';
    public static $LISTENER_CLASSPATH = 'EMAIL_EVENT_CONFIGURATION_LISTENER_CLASSPATH';

    public static function jclinit() {
        if (self::$jci_UserEmailEventConfigurationData) {
            return;
        }
        self::$jci_UserEmailEventConfigurationData = true;
    }

    public function initFields_UserEmailEventConfigurationData() {
        return $this;
    }
    public function jinit_UserEmailEventConfigurationData_0() {
        $this->jinit_Object_0();
        $this->initFields_UserEmailEventConfigurationData();
        return $this;
    }
}

\org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventConfigurationData::jclinit();

