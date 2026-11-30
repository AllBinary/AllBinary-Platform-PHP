<?php
// Generated Code Do Not Modify
namespace org\allbinary;

class J2SEUtil extends \java\lang\Object_ {
    public static $jci_J2SEUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_J2SEUtil) {
            return;
        }
        self::$jci_J2SEUtil = true;
        self::$instance = (new \org\allbinary\J2SEUtil())->jinit_J2SEUtil_0();
    }

    public function initFields_J2SEUtil() {
        return $this;
    }

    public function jinit_J2SEUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_J2SEUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getHashMapAsArray_1($hashMap) {
        $objectArray = $hashMap->keySet_0()->toArray_0();
        return $objectArray;
    }
    public function getMapAsArray_1($map) {
        $objectArray = $map->keySet_0()->toArray_0();
        return $objectArray;
    }
    public function getSetAsArray_1($set) {
        $objectArray = $set->toArray_0();
        return $objectArray;
    }
}

\org\allbinary\J2SEUtil::jclinit();

