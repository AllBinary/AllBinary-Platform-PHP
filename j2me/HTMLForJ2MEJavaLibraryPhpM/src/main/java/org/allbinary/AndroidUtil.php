<?php
// Generated Code Do Not Modify
namespace org\allbinary;

class AndroidUtil extends \java\lang\Object_ {
    public static $jci_AndroidUtil = false;

    public static function jclinit() {
        if (self::$jci_AndroidUtil) {
            return;
        }
        self::$jci_AndroidUtil = true;
    }

    public function initFields_AndroidUtil() {
        return $this;
    }
    public function jinit_AndroidUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AndroidUtil();
        return $this;
    }
    public static function isMemoryRestrictive_0() {
        return false;
    }
    public static function isAndroid_0() {
        return false;
    }
}

\org\allbinary\AndroidUtil::jclinit();

