<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic\configuration\profile;

class GenericProfileData extends \java\lang\Object_ {
    public static $jci_GenericProfileData = false;
    public static $NAME = 'GENERIC_PROFILE_NAME';

    public static function jclinit() {
        if (self::$jci_GenericProfileData) {
            return;
        }
        self::$jci_GenericProfileData = true;
    }

    public function initFields_GenericProfileData() {
        return $this;
    }
    public function jinit_GenericProfileData_0() {
        $this->jinit_Object_0();
        $this->initFields_GenericProfileData();
        return $this;
    }
}

\org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileData::jclinit();

