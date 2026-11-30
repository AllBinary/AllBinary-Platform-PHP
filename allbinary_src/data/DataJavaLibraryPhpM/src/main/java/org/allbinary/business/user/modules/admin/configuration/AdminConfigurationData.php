<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\configuration;

class AdminConfigurationData extends \java\lang\Object_ {
    public static $jci_AdminConfigurationData = false;
    public static $CONTEXTNAME = 'Admin';

    public static function jclinit() {
        if (self::$jci_AdminConfigurationData) {
            return;
        }
        self::$jci_AdminConfigurationData = true;
    }

    public function initFields_AdminConfigurationData() {
        return $this;
    }

    public function jinit_AdminConfigurationData_0() {
        $this->jinit_Object_0();
        $this->initFields_AdminConfigurationData();
        return $this;
    }
}

\org\allbinary\business\user\modules\admin\configuration\AdminConfigurationData::jclinit();

