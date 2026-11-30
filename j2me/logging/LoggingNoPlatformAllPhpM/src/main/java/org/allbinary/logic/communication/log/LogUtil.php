<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class LogUtil extends \java\lang\Object_ {
    public static $jci_LogUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LogUtil) {
            return;
        }
        self::$jci_LogUtil = true;
        self::$instance = (new \org\allbinary\logic\communication\log\LogUtil())->jinit_LogUtil_0();
    }

    public function initFields_LogUtil() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_LogUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_LogUtil();
        return $this;
    }
    public function putL_1($log) {
        $specialMessage = $log->getSpecialMessage_0();
        $anyType = $log->getObject_0();
        $functionName = $log->getFunctionName_0();
        $exception = $log->getThrowable_0();
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function putF_3($specialMessage, $anyType, $functionName) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function putFS_3($specialMessage, $className, $functionName) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function put_4($specialMessage, $anyType, $functionName, $exception) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\logic\communication\log\LogUtil::jclinit();

