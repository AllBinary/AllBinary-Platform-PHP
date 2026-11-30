<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment;

class PaymentException extends \java\lang\Exception {
    public static $jci_PaymentException = false;

    public static function jclinit() {
        if (self::$jci_PaymentException) {
            return;
        }
        self::$jci_PaymentException = true;
    }

    public function initFields_PaymentException() {
        return $this;
    }
    public function jinit_PaymentException_1($error) {
        $this->jinit_Exception_1($error);
        $this->initFields_PaymentException();
        return $this;
    }
}

\org\allbinary\business\user\commerce\money\payment\PaymentException::jclinit();

