<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\configuration\server;

class EmailServerConfigurationData extends \java\lang\Object_ {
    public static $jci_EmailServerConfigurationData = false;
    public static $NAME = 'EMAIL_SERVER_CONFIGURATION_NAME';
    public static $SERVER = 'EMAIL_SERVER_CONFIGURATION_SERVER';
    public static $ACCOUNT = 'EMAIL_SERVER_CONFIGURATION_ACCOUNT';
    public static $PASSWORD = 'EMAIL_SERVER_CONFIGURATION_PASSWORD';

    public static function jclinit() {
        if (self::$jci_EmailServerConfigurationData) {
            return;
        }
        self::$jci_EmailServerConfigurationData = true;
    }

    public function initFields_EmailServerConfigurationData() {
        return $this;
    }
    public function jinit_EmailServerConfigurationData_0() {
        $this->jinit_Object_0();
        $this->initFields_EmailServerConfigurationData();
        return $this;
    }
}

\org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfigurationData::jclinit();

