<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class LogUtil extends \java\lang\Object_ {
    public $logFormatUtil = null;
    public $LABEL = null;
    public $LOG_SUCCESS = null;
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
        $this->logFormatUtil = \org\allbinary\logic\communication\log\LogFormatUtil::getInstance_0();
        $this->LABEL = 'org.allbinary';
        $this->LOG_SUCCESS = 'org.allbinary: ';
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
        if (($log !== null)) {
            $this->put_4($specialMessage, $anyType, $functionName, $exception);
        }
    }
    public function putF_3($specialMessage, $anyType, $functionName) {
    }
    public function putFS_3($specialMessage, $className, $functionName) {
    }
    public function put_4($specialMessage, $anyType, $functionName, $exception) {
        $className = $this->LABEL;
        $className = \JR::getClass($anyType)->getName_0();
        $message = $this->logFormatUtil->get_4($className, $functionName, $specialMessage, $exception);
        \org\allbinary\logic\communication\log\android::$util->Log->i_2($this->LABEL, (\JR::s($this->LOG_SUCCESS) . \JR::s($message)));
    }
}

\org\allbinary\logic\communication\log\LogUtil::jclinit();

