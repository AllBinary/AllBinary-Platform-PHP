<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java\exception;

class ExceptionUtil extends \java\lang\Object_ {
    public $PRETEND_EXCEPTION = null;
    public static $jci_ExceptionUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ExceptionUtil) {
            return;
        }
        self::$jci_ExceptionUtil = true;
        self::$instance = (new \org\allbinary\logic\java\exception\ExceptionUtil())->jinit_ExceptionUtil_0();
    }

    public function initFields_ExceptionUtil() {
        $this->PRETEND_EXCEPTION = (new \java\lang\Exception())->jinit_Exception_1('Not Really An Exception');
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ExceptionUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ExceptionUtil();
        return $this;
    }
    public function getStackTrace_1($e) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\logic\java\exception\ExceptionUtil::jclinit();

