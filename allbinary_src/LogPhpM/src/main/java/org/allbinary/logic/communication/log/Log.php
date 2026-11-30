<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class Log extends \java\lang\Object_ {
    public $logFormatUtil = null;
    public $specialMessage = null;
    public $anyType = null;
    public $functionName = null;
    public $exception = null;
    public static $jci_Log = false;

    public static function jclinit() {
        if (self::$jci_Log) {
            return;
        }
        self::$jci_Log = true;
    }

    public function initFields_Log() {
        $this->logFormatUtil = \org\allbinary\logic\communication\log\LogFormatUtil::getInstance_0();
        return $this;
    }
    public function jinit_Log_4($specialMessage, $anyType, $functionName, $exception) {
        $this->jinit_Object_0();
        $this->initFields_Log();
        $this->specialMessage = $specialMessage;
        $this->anyType = $anyType;
        $this->functionName = $functionName;
        $this->exception = $exception;
        return $this;
    }
    public function getSpecialMessage_0() {
        return $this->specialMessage;
    }
    public function getObject_0() {
        return $this->anyType;
    }
    public function getFunctionName_0() {
        return $this->functionName;
    }
    public function getThrowable_0() {
        return $this->exception;
    }
    public function toString_0() {
        $className = \org\allbinary\string\CommonStrings::getInstance_0()->EMPTY;
        $clazz = \JR::getClass($this->anyType);
        if (($clazz->getName_0() !== null)) {
            $className = $clazz->getName_0();
        }
        return $this->logFormatUtil->get_4($className, $this->functionName, $this->specialMessage, $this->exception);
    }
}

\org\allbinary\logic\communication\log\Log::jclinit();

