<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\configuration\user;

class UserEmailConfigurationData extends \java\lang\Object_ {
    public static $jci_UserEmailConfigurationData = false;
    public static $NAME = 'USER_EMAIL_CONFIGURATION_NAME';

    public static function jclinit() {
        if (self::$jci_UserEmailConfigurationData) {
            return;
        }
        self::$jci_UserEmailConfigurationData = true;
    }

    public function initFields_UserEmailConfigurationData() {
        return $this;
    }
    public function jinit_UserEmailConfigurationData_0() {
        $this->jinit_Object_0();
        $this->initFields_UserEmailConfigurationData();
        return $this;
    }
}

\org\allbinary\logic\communication\smtp\configuration\user\UserEmailConfigurationData::jclinit();

