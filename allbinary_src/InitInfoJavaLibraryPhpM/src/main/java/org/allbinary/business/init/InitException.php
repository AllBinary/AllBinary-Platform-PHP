<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init;

class InitException extends \java\lang\Exception {
    public static $jci_InitException = false;

    public static function jclinit() {
        if (self::$jci_InitException) {
            return;
        }
        self::$jci_InitException = true;
    }

    public function initFields_InitException() {
        return $this;
    }
    public function jinit_InitException_0() {
        $this->jinit_Exception_0();
        $this->initFields_InitException();
        return $this;
    }
    public function jinit_InitException_1($msg) {
        $this->jinit_Exception_1($msg);
        $this->initFields_InitException();
        return $this;
    }
}

\org\allbinary\business\init\InitException::jclinit();

