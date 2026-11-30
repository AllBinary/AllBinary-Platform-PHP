<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class LicenseUtil extends \java\lang\Object_ {
    public static $jci_LicenseUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LicenseUtil) {
            return;
        }
        self::$jci_LicenseUtil = true;
        self::$instance = (new \org\allbinary\logic\system\security\licensing\LicenseUtil())->jinit_LicenseUtil_0();
    }

    public function initFields_LicenseUtil() {
        return $this;
    }

    public function jinit_LicenseUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_LicenseUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function init_0() {
    }
    public function isRunning_0() {
        return false;
    }
    public function setRunning_1($running) {
    }
    public function shouldWait_1($commandListener) {
        return $this->isRunning_0();
    }
}

\org\allbinary\logic\system\security\licensing\LicenseUtil::jclinit();

