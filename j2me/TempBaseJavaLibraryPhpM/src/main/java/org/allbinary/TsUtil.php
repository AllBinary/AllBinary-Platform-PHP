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
    public function longBitsToDouble_1($bits) {
        return \java\lang\Double::longBitsToDouble_1($bits);
    }
    public function intBitsToFloat_1($bits) {
        return \java\lang\Float_::intBitsToFloat_1($bits);
    }
    public function hashCode_1($anyType) {
        return \JV::hashCode_0($anyType);
    }
    public function waitFor_2($any, $timeoutMillis) {
        $anyType = $any;
        $anyType->wait_1($timeoutMillis);
    }
    public function compareTo_2($a, $b) {
        return \JS::compareTo_1($a, $b);
    }
}

\org\allbinary\TsUtil::jclinit();

