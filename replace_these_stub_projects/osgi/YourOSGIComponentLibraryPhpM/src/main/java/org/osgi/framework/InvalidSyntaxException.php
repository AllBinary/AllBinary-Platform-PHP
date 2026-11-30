<?php
// Generated Code Do Not Modify
namespace org\osgi\framework;

class InvalidSyntaxException extends \java\lang\Exception {
    public static $jci_InvalidSyntaxException = false;

    public static function jclinit() {
        if (self::$jci_InvalidSyntaxException) {
            return;
        }
        self::$jci_InvalidSyntaxException = true;
    }

    public function initFields_InvalidSyntaxException() {
        return $this;
    }

    public function jinit_InvalidSyntaxException_0() {
        $this->jinit_Exception_0();
        $this->initFields_InvalidSyntaxException();
        return $this;
    }
}

\org\osgi\framework\InvalidSyntaxException::jclinit();

