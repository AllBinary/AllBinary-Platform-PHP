<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\configuration;

class UserConfigurationData extends \java\lang\Object_ {
    public static $jci_UserConfigurationData = false;
    public static $NAME = 'USER_CONFIGURATION_NAME';
    public static $UNCRYPTED_EXTENSION = null;
    public static $ENCRYPTED_EXTENSION = null;

    public static function jclinit() {
        if (self::$jci_UserConfigurationData) {
            return;
        }
        self::$jci_UserConfigurationData = true;
        self::$UNCRYPTED_EXTENSION = \org\allbinary\logic\io\file\CommonDataFileStrings::getInstance_0()->UNCRYPTED_EXTENSION;
        self::$ENCRYPTED_EXTENSION = \org\allbinary\logic\io\file\CommonDataFileStrings::getInstance_0()->ENCRYPTED_EXTENSION;
    }

    public function initFields_UserConfigurationData() {
        return $this;
    }
    public function jinit_UserConfigurationData_0() {
        $this->jinit_Object_0();
        $this->initFields_UserConfigurationData();
        return $this;
    }
}

\org\allbinary\business\user\modules\configuration\UserConfigurationData::jclinit();

