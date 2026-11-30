<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class PreLogUtil extends \java\lang\Object_ {
    public static $jci_PreLogUtil = false;

    public static function jclinit() {
        if (self::$jci_PreLogUtil) {
            return;
        }
        self::$jci_PreLogUtil = true;
    }

    public function initFields_PreLogUtil() {
        return $this;
    }
    public function jinit_PreLogUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_PreLogUtil();
        return $this;
    }
    public static function put_3($specialMessage, $anyType, $functionName) {
        \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($specialMessage, $anyType, $functionName, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT);
    }
    public static function putOE_4($specialMessage, $anyType, $functionName, $exception) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public static function putSE_4($specialMessage, $className, $functionName, $exception) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\logic\communication\log\PreLogUtil::jclinit();

