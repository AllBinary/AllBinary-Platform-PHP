<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class LogUtil extends \java\lang\Object_ {
    public $logFormatUtil = null;
    public static $jci_LogUtil = false;
    public static $instance = null;
    public static $LOG_SUCCESS = 'org.allbinary: ';

    public static function jclinit() {
        if (self::$jci_LogUtil) {
            return;
        }
        self::$jci_LogUtil = true;
        self::$instance = (new \org\allbinary\logic\communication\log\LogUtil())->jinit_LogUtil_0();
    }

    public function initFields_LogUtil() {
        $this->logFormatUtil = \org\allbinary\logic\communication\log\LogFormatUtil::getInstance_0();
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
        $this->put_4($specialMessage, $anyType, $functionName, $exception);
    }
    public function putF_3($specialMessage, $anyType, $functionName) {
        $className = \org\allbinary\string\CommonStrings::getInstance_0()->EMPTY;
        if ((\JR::getClass($anyType)->getName_0() !== null)) {
            $className = \JR::newString((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\JR::getClass($anyType)->getName_0())->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COLON)->append_1(\java\lang\Integer::toHexString_1(\org\allbinary\logic\TsUtil::getInstance_0()->hashCode_1($anyType)))->toString_0());
        }
        $message = $this->logFormatUtil->getS_3($className, $functionName, $specialMessage);
        \java\lang\System::$out->print_1(self::$LOG_SUCCESS);
        \java\lang\System::$out->println_1($message);
    }
    public function putFS_3($specialMessage, $className, $functionName) {
        $className = \JR::newString((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($className)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COLON)->append_1(\java\lang\Integer::toHexString_1(\org\allbinary\logic\TsUtil::getInstance_0()->hashCode_1($this->anyType)))->toString_0());
        $message = $this->logFormatUtil->getS_3($className, $functionName, $specialMessage);
        \java\lang\System::$out->print_1(self::$LOG_SUCCESS);
        \java\lang\System::$out->println_1($message);
    }
    public function put_4($specialMessage, $anyType, $functionName, $exception) {
        $className = \org\allbinary\string\CommonStrings::getInstance_0()->EMPTY;
        if ((\JR::getClass($anyType)->getName_0() !== null)) {
            $className = \JR::newString((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\JR::getClass($anyType)->getName_0())->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COLON)->append_1(\java\lang\Integer::toHexString_1(\org\allbinary\logic\TsUtil::getInstance_0()->hashCode_1($anyType)))->toString_0());
        }
        $message = $this->logFormatUtil->get_4($className, $functionName, $specialMessage, $exception);
        \java\lang\System::$out->print_1(self::$LOG_SUCCESS);
        \java\lang\System::$out->println_1($message);
    }
}

\org\allbinary\logic\communication\log\LogUtil::jclinit();

