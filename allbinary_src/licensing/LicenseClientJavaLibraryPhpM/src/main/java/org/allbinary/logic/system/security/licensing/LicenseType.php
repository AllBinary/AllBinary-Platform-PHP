<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class LicenseType extends \java\lang\Object_ {
    public $name = null;
    public static $jci_LicenseType = false;

    public static function jclinit() {
        if (self::$jci_LicenseType) {
            return;
        }
        self::$jci_LicenseType = true;
    }

    public function initFields_LicenseType() {
        return $this;
    }
    public function jinit_LicenseType_1($name) {
        $this->jinit_Object_0();
        $this->initFields_LicenseType();
        $this->setName_1($name);
        return $this;
    }
    public function setName_1($name) {
        $this->name = $name;
    }
    public function getName_0() {
        return $this->name;
    }
}

\org\allbinary\logic\system\security\licensing\LicenseType::jclinit();

