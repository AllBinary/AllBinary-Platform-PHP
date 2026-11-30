<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class ExceptionFactory extends \java\lang\Object_ {
    public static $jci_ExceptionFactory = false;

    public static function jclinit() {
        if (self::$jci_ExceptionFactory) {
            return;
        }
        self::$jci_ExceptionFactory = true;
    }

    public function initFields_ExceptionFactory() {
        return $this;
    }

    public function jinit_ExceptionFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ExceptionFactory();
        return $this;
    }
    public static function createThrowable_1($message) {
        return (new \java\lang\Throwable())->jinit_Throwable_1($message);
    }
}

\org\allbinary\logic\communication\log\ExceptionFactory::jclinit();

