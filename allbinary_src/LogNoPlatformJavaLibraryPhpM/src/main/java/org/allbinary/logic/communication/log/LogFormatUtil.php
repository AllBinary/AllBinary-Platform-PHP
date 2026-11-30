<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class LogFormatUtil extends \java\lang\Object_ {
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
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getS_3($className, $functionName, $specialMessage) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getO_1($exception) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\logic\communication\log\LogFormatUtil::jclinit();

