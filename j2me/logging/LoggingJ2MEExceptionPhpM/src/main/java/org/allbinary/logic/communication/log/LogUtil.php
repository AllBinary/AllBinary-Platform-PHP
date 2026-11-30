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
        if ((\JR::same($log, \org\allbinary\logic\communication\log\LogFactory::$LOG))) {
            return;
        }
        $exception = $log->getThrowable_0();
        if (($exception === null)) {
            return;
        }
        $specialMessage = $log->getSpecialMessage_0();
        $anyType = $log->getObject_0();
        $functionName = $log->getFunctionName_0();
        $this->put_4($specialMessage, $anyType, $functionName, $exception);
    }
    public function putF_3($specialMessage, $anyType, $functionName) {
    }
    public function putFS_3($specialMessage, $className, $functionName) {
    }
    public function put_4($specialMessage, $anyType, $functionName, $exception) {
        $className = \org\allbinary\string\CommonStrings::getInstance_0()->EMPTY;
        if ((\JR::getClass($anyType)->getName_0() !== null)) {
            $className = \JR::newString(\JR::getClass($anyType)->getName_0());
        }
        $message = $this->logFormatUtil->get_4($className, $functionName, $specialMessage, $exception);
        \java\lang\System::$out->print_1($this->LOG_SUCCESS);
        \java\lang\System::$out->println_1($message);
    }
}

\org\allbinary\logic\communication\log\LogUtil::jclinit();

