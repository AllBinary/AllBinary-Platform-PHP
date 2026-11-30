<?php
// Generated Code Do Not Modify
namespace org\allbinary;

class TsUtil extends \java\lang\Object_ {
    public static $jci_TsUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TsUtil) {
            return;
        }
        self::$jci_TsUtil = true;
        self::$instance = (new \org\allbinary\TsUtil())->jinit_TsUtil_0();
    }

    public function initFields_TsUtil() {
        return $this;
    }

    public function jinit_TsUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_TsUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function hashCode_1($anyType) {
        return \JV::hashCode_0($anyType);
    }
    public function waitFor_2($any, $timeoutMillis) {
        $anyType = $any;
        $anyType->wait_1($timeoutMillis);
    }
    public function getRecord_2($anyType, $recordId) {
        return \JR::newArray(0, 0);
    }
    public function compareTo_2($a, $b) {
        return \JS::compareTo_1($a, $b);
    }
    public function equalIgnoreCase_2($a, $b) {
        return \JS::equalsIgnoreCase_1($a, $b);
    }
    public function equalsNotstring_2($anyType, $object2) {
        return \JV::equals_1($anyType, $object2);
    }
    public function toNumberFromChar_1($value) {
        return $value;
    }
    public function toNumber_1($value) {
        return $value;
    }
    public function getByteArray_1($string) {
        return \JS::getBytes_0($string);
    }
    public function isItemListener_1($owner) {
        return false;
    }
    public function printAvailableMethods_1($anyType) {
    }
    public function gc_0() {
        \java\lang\System::gc_0();
    }
}

\org\allbinary\TsUtil::jclinit();

