<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class LicenseInterfaceSingleton extends \java\lang\Object_ {
    public static $jci_LicenseInterfaceSingleton = false;
    public static $licenseInterface = null;

    public static function jclinit() {
        if (self::$jci_LicenseInterfaceSingleton) {
            return;
        }
        self::$jci_LicenseInterfaceSingleton = true;
        self::$licenseInterface = \org\allbinary\logic\system\security\licensing\AbeNoLicense::getInstance_0();
    }

    public function initFields_LicenseInterfaceSingleton() {
        return $this;
    }

    public function jinit_LicenseInterfaceSingleton_0() {
        $this->jinit_Object_0();
        $this->initFields_LicenseInterfaceSingleton();
        return $this;
    }
    public static function getInstance_0() {
        return self::$licenseInterface;
    }
    public static function init_1($licenseInterface) {
        if (($licenseInterface !== null)) {
            self::$licenseInterface = $licenseInterface;
        }
    }
}

\org\allbinary\logic\system\security\licensing\LicenseInterfaceSingleton::jclinit();

