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
        \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($specialMessage, $anyType, $functionName, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT);
    }
    public static function putOE_4($specialMessage, $anyType, $functionName, $exception) {
        $className = \org\allbinary\string\CommonStrings::getInstance_0()->EMPTY;
        if ((\JR::getClass($anyType)->getName_0() !== null)) {
            $className = \JR::newString(\JR::getClass($anyType)->getName_0());
        }
        $message = \org\allbinary\logic\communication\log\LogFormatUtil::getInstance_0()->get_4($className, $functionName, $specialMessage, $exception);
        \java\lang\System::$out->print_1(self::$LOG_SUCCESS);
        \java\lang\System::$out->println_1($message);
    }
    public static function putS_3($specialMessage, $className, $functionName) {
        \org\allbinary\logic\communication\log\PreLogUtil::putSE_4($specialMessage, $className, $functionName, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT);
    }
    public static function putSE_4($specialMessage, $className, $functionName, $exception) {
        $message = \org\allbinary\logic\communication\log\LogFormatUtil::getInstance_0()->get_4($className, $functionName, $specialMessage, $exception);
        \java\lang\System::$out->print_1(self::$LOG_SUCCESS);
        \java\lang\System::$out->println_1($message);
    }
    public static function getClassName_1($anyType) {
        return \JR::getClass($anyType)->getName_0();
    }
}

\org\allbinary\logic\communication\log\PreLogUtil::jclinit();

