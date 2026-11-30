<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class LogUtil extends \java\lang\Object_ {
    public $logFormatUtil = null;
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
        if (($log === null)) {
            return;
        }
        $specialMessage = $log->getSpecialMessage_0();
        $anyType = $log->getObject_0();
        $functionName = $log->getFunctionName_0();
        $exception = $log->getThrowable_0();
        $this->put_4($specialMessage, $anyType, $functionName, $exception);
    }
    public function putF_3($specialMessage, $anyType, $functionName) {
        $className = \org\allbinary\logic\communication\log\PreLogUtil::getClassName_1($anyType);
        if (($className === null)) {
            $className = \org\allbinary\string\CommonStrings::getInstance_0()->EMPTY;
        }
        $message = $this->logFormatUtil->getS_3($className, $functionName, $specialMessage);
        $playN = \playn\core\PlayN::getInstance_0();
        $playN->log_0()->debug_1((\JR::s($this->LOG_SUCCESS) . \JR::s($message)));
    }
    public function putFS_3($specialMessage, $className, $functionName) {
        $message = $this->logFormatUtil->getS_3($className, $functionName, $specialMessage);
        $playN = \playn\core\PlayN::getInstance_0();
        $playN->log_0()->debug_1((\JR::s($this->LOG_SUCCESS) . \JR::s($message)));
    }
    public function put_4($specialMessage, $anyType, $functionName, $exception) {
        $className = \org\allbinary\logic\communication\log\PreLogUtil::getClassName_1($anyType);
        if (($className === null)) {
            $className = \org\allbinary\string\CommonStrings::getInstance_0()->EMPTY;
        }
        $message = $this->logFormatUtil->get_4($className, $functionName, $specialMessage, $exception);
        $playN = \playn\core\PlayN::getInstance_0();
        if (($exception !== null)) {
            $playN->log_0()->error_2((\JR::s($this->LOG_SUCCESS) . \JR::s($message)), $exception);
        } else {
            $playN->log_0()->debug_1((\JR::s($this->LOG_SUCCESS) . \JR::s($message)));
        }
    }
}

\org\allbinary\logic\communication\log\LogUtil::jclinit();

