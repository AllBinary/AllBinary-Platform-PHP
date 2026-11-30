<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class LogUtil extends \java\lang\Object_ {
    public $MESSAGE = null;
    public $isFirstException = false;
    public $timeDelayHelper = null;
    public $abeClientInformation = null;
    public $stringBuffer = null;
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
        $this->MESSAGE = 'message';
        $this->isFirstException = true;
        $this->timeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(200000);
        $this->stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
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
    }
    public function putFS_3($specialMessage, $className, $functionName) {
    }
    public function put_4($specialMessage, $anyType, $functionName, $exception) {
        if (($exception !== null)) {
            if ((\JS::compareTo_1(\JR::getClass($exception)->getName_0(), \JR::classOf('\org\apache\xmlrpc\XmlRpcException')->getName_0()) == 0)) {
                return;
            }
            if ((\JS::compareTo_1(\JR::getClass($exception)->getName_0(), \JR::classOf('\java\io\IOException')->getName_0()) == 0)) {
                return;
            }
            if (($this->isFirstException || $this->timeDelayHelper->isTimeTNT_0())) {
                $className = \org\allbinary\string\CommonStrings::getInstance_0()->EMPTY;
                $this->isFirstException = false;
                if ((($anyType !== null) && (\JR::getClass($anyType)->getName_0() !== null))) {
                    $className = \JR::newString(\JR::getClass($anyType)->getName_0());
                }
                $message = \org\allbinary\logic\communication\log\LogFormatUtil::getInstance_0()->get_4($className, $functionName, $specialMessage, $exception);
                try {
                    \java\lang\System::$out->println_1('Eeeek');
                    if (($this->abeClientInformation === null)) {
                        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
                    }
                    $hashtable = $this->abeClientInformation->toHashtable_0();
                    $this->stringBuffer->delete_2(0, $this->stringBuffer->length_0());
                    $this->stringBuffer->append_1($message);
                    $this->stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
                    $this->stringBuffer->append_1(\org\allbinary\canvas\SpecialMessageUtil::getInstance_0()->get_0());
                    $hashtable->put_2($this->MESSAGE, $this->stringBuffer->toString_0());
                    (new \org\allbinary\logic\communication\log\XmlRpcRemoteLogClient())->jinit_XmlRpcRemoteLogClient_1($this->abeClientInformation)->get_1($hashtable);
                } catch (\Throwable $jxN70953) {
                    $jcN70953 = \JR::caught($jxN70953);
                    if (true) {
                        $e = $jcN70953;
                    \java\lang\System::$out->println_1('Exception');
                    $e->printStackTrace_0();
                    } else {
                        throw $jxN70953;
                    }
                }
            }
        }
    }
}

\org\allbinary\logic\communication\log\LogUtil::jclinit();

