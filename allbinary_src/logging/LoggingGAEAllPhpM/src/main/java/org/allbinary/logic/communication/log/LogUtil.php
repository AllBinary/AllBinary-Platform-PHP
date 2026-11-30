<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class LogUtil extends \java\lang\Object_ {
    public $logger = null;
    public $logFormatUtil = null;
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
        $this->logger = \java\util\logging\Logger::getLogger_1(\JR::classOf('\org\allbinary\logic\communication\log\LogUtil')->getName_0());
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
        $this->put_4($specialMessage, $anyType, $functionName, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT);
    }
    public function putFS_3($specialMessage, $className, $functionName) {
        $this->putS_4($specialMessage, $className, $functionName, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT);
    }
    public function put_4($specialMessage, $anyType, $functionName, $exception) {
        try {
            $className = \org\allbinary\string\CommonStrings::getInstance_0()->EMPTY;
            $clazz = \JR::getClass($anyType);
            if (($clazz->getName_0() !== null)) {
                $className = $clazz->getName_0();
            }
            $message = $this->logFormatUtil->getS_3($className, $functionName, $specialMessage);
            if (($exception !== null)) {
                $this->logger->log_3(\java\util\logging\Level::$SEVERE, $message, $exception);
            } else {
                $this->logger->log_2(\java\util\logging\Level::$INFO, $message);
            }
        } catch (\Throwable $jxN70065) {
            $jcN70065 = \JR::caught($jxN70065);
            if (($jcN70065 instanceof \java\lang\Exception)) {
                $e = $jcN70065;
            } else {
                throw $jxN70065;
            }
        }
    }
    public function putS_4($specialMessage, $className, $functionName, $exception) {
        try {
            $message = $this->logFormatUtil->getS_3($className, $functionName, $specialMessage);
            if (($exception !== null)) {
                $this->logger->log_3(\java\util\logging\Level::$SEVERE, $message, $exception);
            } else {
                $this->logger->log_2(\java\util\logging\Level::$INFO, $message);
            }
        } catch (\Throwable $jxN70635) {
            $jcN70635 = \JR::caught($jxN70635);
            if (($jcN70635 instanceof \java\lang\Exception)) {
                $e = $jcN70635;
            } else {
                throw $jxN70635;
            }
        }
    }
}

\org\allbinary\logic\communication\log\LogUtil::jclinit();

