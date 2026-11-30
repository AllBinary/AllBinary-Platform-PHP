<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class LogFactory extends \java\lang\Object_ {
    public static $jci_LogFactory = false;

    public static function jclinit() {
        if (self::$jci_LogFactory) {
            return;
        }
        self::$jci_LogFactory = true;
    }

    public function initFields_LogFactory() {
        return $this;
    }

    public function jinit_LogFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LogFactory();
        return $this;
    }
    public static function getInstance_4($specialMessage, $anyType, $functionName, $exception) {
        return (new \org\allbinary\logic\communication\log\Log())->jinit_Log_4($specialMessage, $anyType, $functionName, $exception);
    }
    public static function getInstanceF_3($specialMessage, $anyType, $functionName) {
        return null;
    }
    public static function getInstanceSE_4($specialMessage, $className, $functionName, $exception) {
        return \org\allbinary\logic\communication\log\LogFactory::getInstance_4($specialMessage, $className, $functionName, $exception);
    }
}

\org\allbinary\logic\communication\log\LogFactory::jclinit();

