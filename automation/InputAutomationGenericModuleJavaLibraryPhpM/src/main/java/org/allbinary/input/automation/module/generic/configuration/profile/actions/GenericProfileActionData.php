<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic\configuration\profile\actions;

class GenericProfileActionData extends \java\lang\Object_ {
    public static $jci_GenericProfileActionData = false;
    public static $NAME = 'GENERIC_CONFIGURATION_PROFILE_ACTION_NAME';
    public static $SCRIPT = 'GENERIC_CONFIGURATION_PROFILE_ACTION_SCRIPT';

    public static function jclinit() {
        if (self::$jci_GenericProfileActionData) {
            return;
        }
        self::$jci_GenericProfileActionData = true;
    }

    public function initFields_GenericProfileActionData() {
        return $this;
    }
    public function jinit_GenericProfileActionData_0() {
        $this->jinit_Object_0();
        $this->initFields_GenericProfileActionData();
        return $this;
    }
}

\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionData::jclinit();

