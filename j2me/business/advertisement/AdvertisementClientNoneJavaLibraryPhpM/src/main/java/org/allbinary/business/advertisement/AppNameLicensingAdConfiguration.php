<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement;

class AppNameLicensingAdConfiguration extends \org\allbinary\business\advertisement\AdConfiguration {
    public static $jci_AppNameLicensingAdConfiguration = false;

    public static function jclinit() {
        if (self::$jci_AppNameLicensingAdConfiguration) {
            return;
        }
        self::$jci_AppNameLicensingAdConfiguration = true;
    }

    public function initFields_AppNameLicensingAdConfiguration() {
        return $this;
    }
    public function jinit_AppNameLicensingAdConfiguration_0() {
        $this->jinit_AdConfiguration_1(\JR::arr([\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING]));
        $this->initFields_AppNameLicensingAdConfiguration();
        return $this;
    }
}

\org\allbinary\business\advertisement\AppNameLicensingAdConfiguration::jclinit();

