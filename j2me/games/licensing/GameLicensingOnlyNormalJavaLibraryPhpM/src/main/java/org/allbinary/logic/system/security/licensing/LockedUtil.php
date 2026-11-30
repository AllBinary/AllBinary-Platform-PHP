<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class LockedUtil extends \java\lang\Object_ implements \org\allbinary\logic\system\security\licensing\LockedUtilInterface {
    public static $jci_LockedUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LockedUtil) {
            return;
        }
        self::$jci_LockedUtil = true;
        self::$instance = (new \org\allbinary\logic\system\security\licensing\LockedUtil())->jinit_LockedUtil_0();
    }

    public function initFields_LockedUtil() {
        return $this;
    }

    public function jinit_LockedUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_LockedUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function isLocked_0() {
        return false;
    }
    public function isLockedFeature_1($lockableFeatrue) {
        return false;
    }
}

\org\allbinary\logic\system\security\licensing\LockedUtil::jclinit();

