<?php
// Generated Code Do Not Modify
namespace org\allbinary;

class AndroidUtil extends \java\lang\Object_ {
    public static $jci_AndroidUtil = false;
    public static $NULL_ACTIVITY = null;
    public static $version = 0;

    public static function jclinit() {
        if (self::$jci_AndroidUtil) {
            return;
        }
        self::$jci_AndroidUtil = true;
        self::$NULL_ACTIVITY = (new \android\app\Activity())->jinit_Activity_0();
        self::$version = \java\lang\Integer::parseInt_1(\android\os\Build::$VERSION->SDK);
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
        if ((self::$version < 30)) {
            return true;
        }
        return false;
    }
    public static function isAndroid_0() {
        return true;
    }
}

\org\allbinary\AndroidUtil::jclinit();

