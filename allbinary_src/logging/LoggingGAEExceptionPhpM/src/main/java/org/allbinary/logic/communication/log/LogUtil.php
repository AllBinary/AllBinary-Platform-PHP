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
    public function init_0() {
        \org\allbinary\logic\communication\log\PreLogUtil::put_3('Loggin Initialized', $this, 'init()');
    }
    public function putL_1($log) {
        $exception = $log->getThrowable_0();
        try {
            if (($exception !== null)) {
                $specialMessage = $log->getSpecialMessage_0();
                $anyType = $log->getObject_0();
                $functionName = $log->getFunctionName_0();
                $className = \org\allbinary\string\CommonStrings::getInstance_0()->EMPTY;
                $clazz = \JR::getClass($anyType);
                if (($clazz->getName_0() !== null)) {
                    $className = $clazz->getName_0();
                }
                $message = $this->logFormatUtil->get_4($className, $functionName, $specialMessage, $exception);
                $this->logger->log_2(\java\util\logging\Level::$INFO, $message);
            }
        } catch (\Throwable $jxN69583) {
            $jcN69583 = \JR::caught($jxN69583);
            if (($jcN69583 instanceof \java\lang\Exception)) {
                $e = $jcN69583;
            } else {
                throw $jxN69583;
            }
        }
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
        } catch (\Throwable $jxN70131) {
            $jcN70131 = \JR::caught($jxN70131);
            if (($jcN70131 instanceof \java\lang\Exception)) {
                $e = $jcN70131;
            } else {
                throw $jxN70131;
            }
        }
    }
}

\org\allbinary\logic\communication\log\LogUtil::jclinit();

