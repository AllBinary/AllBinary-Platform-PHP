<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class EnumerationUtil extends \java\lang\Object_ {
    public static $jci_EnumerationUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_EnumerationUtil) {
            return;
        }
        self::$jci_EnumerationUtil = true;
        self::$instance = (new \org\allbinary\util\EnumerationUtil())->jinit_EnumerationUtil_0();
    }

    public function initFields_EnumerationUtil() {
        return $this;
    }

    public function jinit_EnumerationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_EnumerationUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function hasMoreElements_1($enumeration) {
        return $enumeration->hasMoreElements_0();
    }
    public function nextElement_1($enumeration) {
        return $enumeration->nextElement_0();
    }
    public function getAsArray_1($enumeration) {
        $basicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        while ($this->hasMoreElements_1($enumeration)) {
            $basicArrayList->add_1($this->nextElement_1($enumeration));
        }
        return $basicArrayList->toArray_0();
    }
}

\org\allbinary\util\EnumerationUtil::jclinit();

