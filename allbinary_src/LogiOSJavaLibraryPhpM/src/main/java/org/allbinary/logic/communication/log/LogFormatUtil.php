<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class LogFormatUtil extends \java\lang\Object_ {
    public $timeStampUtil = null;
    public $commonSeps = null;
    public $NONE = null;
    public $LOG_ERROR = null;
    public $EMPTY = null;
    public $STACK_TRACE = null;
    public $TIME = null;
    public $CLASS_NAME = null;
    public $FUNCTION_CALL = null;
    public $SPECIAL_MESSAGE = null;
    public $stringUtil = null;
    public $exceptionUtil = null;
    public $nullUtil = null;
    public static $jci_LogFormatUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LogFormatUtil) {
            return;
        }
        self::$jci_LogFormatUtil = true;
        self::$instance = (new \org\allbinary\logic\communication\log\LogFormatUtil())->jinit_LogFormatUtil_0();
    }

    public function initFields_LogFormatUtil() {
        $this->timeStampUtil = \org\allbinary\time\TimeStampUtil::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->NONE = 'None';
        $this->LOG_ERROR = "\nLog-Error: ";
        $this->EMPTY = 'Empty';
        $this->STACK_TRACE = "\nStack Trace: ";
        $this->TIME = 'Time: ';
        $this->CLASS_NAME = $this->commonSeps->SPACE;
        $this->FUNCTION_CALL = \org\allbinary\string\CommonLabels::getInstance_0()->COLON_SEP;
        $this->SPECIAL_MESSAGE = '> ';
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->exceptionUtil = \org\allbinary\logic\java\exception\ExceptionUtil::getInstance_0();
        $this->nullUtil = \org\allbinary\logic\NullUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_LogFormatUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_LogFormatUtil();
        return $this;
    }
    public function get_4($className, $functionName, $specialMessage, $exception) {
        $stringBuffer = $this->getF_2($className, $functionName);
        $stringBuffer->append_1($this->getO_1($exception));
        $stringBuffer->append_1($this->SPECIAL_MESSAGE);
        $stringBuffer->append_1($specialMessage);
        $stringBuffer->append_1($this->commonSeps->NEW_LINE);
        return $stringBuffer->toString_0();
    }
    public function getS_3($className, $functionName, $specialMessage) {
        $stringBuffer = $this->getF_2($className, $functionName);
        $stringBuffer->append_1($this->SPECIAL_MESSAGE);
        $stringBuffer->append_1($specialMessage);
        $stringBuffer->append_1($this->commonSeps->NEW_LINE);
        return $stringBuffer->toString_0();
    }
    public function getF_2($className, $functionName) {
        if (($functionName === null)) {
            $functionName = $this->NONE;
        }
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->TIME);
        $stringBuffer->append_1($this->timeStampUtil->getAsString_0());
        $stringBuffer->append_1($this->CLASS_NAME);
        $stringBuffer->append_1($className);
        $stringBuffer->append_1($this->FUNCTION_CALL);
        $stringBuffer->append_1($functionName);
        return $stringBuffer;
    }
    public function getO_1($exception) {
        if ((!\JR::same($exception, $this->nullUtil->NULL_OBJECT))) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->LOG_ERROR);
            $exceptionAsString = \JV::toString_0($exception);
            if (($exceptionAsString !== null)) {
                $stringBuffer->append_1($exceptionAsString);
            } else {
                $stringBuffer->append_1($this->EMPTY);
            }
            $stringBuffer->append_1($this->STACK_TRACE);
            if ((!\JR::same($exception, $this->nullUtil->NULL_OBJECT))) {
                $stringBuffer->append_1($this->exceptionUtil->getStackTrace_1($exception));
            } else {
                $stringBuffer->append_1($this->stringUtil->NULL_STRING);
            }
            return $stringBuffer->toString_0();
        } else {
            return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        }
    }
}

\org\allbinary\logic\communication\log\LogFormatUtil::jclinit();

