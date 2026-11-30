<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class PreLogUtil extends \java\lang\Object_ {
    public static $jci_PreLogUtil = false;
    public static $LOG_SUCCESS = 'org.allbinary: ';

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
        $className = \org\allbinary\logic\communication\log\PreLogUtil::getClassName_1($anyType);
        if (($className === null)) {
            $className = \org\allbinary\string\CommonStrings::getInstance_0()->EMPTY;
        }
        $className = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($className)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->FORWARD_SLASH)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($anyType))->toString_0();
        $message = \org\allbinary\logic\communication\log\LogFormatUtil::getInstance_0()->getS_3($className, $functionName, $specialMessage);
        \playn\core\PlayN::getInstance_0()->log_0()->debug_1((\JR::s(self::$LOG_SUCCESS) . \JR::s($message)));
    }
    public static function putOE_4($specialMessage, $anyType, $functionName, $exception) {
        $className = \org\allbinary\logic\communication\log\PreLogUtil::getClassName_1($anyType);
        if (($className === null)) {
            $className = \org\allbinary\string\CommonStrings::getInstance_0()->EMPTY;
        }
        $className = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($className)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->FORWARD_SLASH)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($anyType))->toString_0();
        $message = \org\allbinary\logic\communication\log\LogFormatUtil::getInstance_0()->get_4($className, $functionName, $specialMessage, $exception);
        \playn\core\PlayN::getInstance_0()->log_0()->error_2((\JR::s(self::$LOG_SUCCESS) . \JR::s($message)), $exception);
    }
    public static function putS_3($specialMessage, $className, $functionName) {
        $message = \org\allbinary\logic\communication\log\LogFormatUtil::getInstance_0()->getS_3($className, $functionName, $specialMessage);
        \playn\core\PlayN::getInstance_0()->log_0()->debug_1((\JR::s(self::$LOG_SUCCESS) . \JR::s($message)));
    }
    public static function putSE_4($specialMessage, $className, $functionName, $exception) {
        $message = \org\allbinary\logic\communication\log\LogFormatUtil::getInstance_0()->get_4($className, $functionName, $specialMessage, $exception);
        \playn\core\PlayN::getInstance_0()->log_0()->error_2((\JR::s(self::$LOG_SUCCESS) . \JR::s($message)), $exception);
    }
    public static function getClassName_1($anyType) {
        return \JR::abstractMethod('getClassName');
    }
}

\org\allbinary\logic\communication\log\PreLogUtil::jclinit();
// jdeclare: getClassName_1

