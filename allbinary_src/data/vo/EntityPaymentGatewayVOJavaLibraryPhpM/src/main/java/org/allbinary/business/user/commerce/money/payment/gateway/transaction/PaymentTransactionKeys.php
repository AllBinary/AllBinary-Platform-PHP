<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\gateway\transaction;

class PaymentTransactionKeys extends \java\lang\Object_ {
    public $key = null;
    public static $jci_PaymentTransactionKeys = false;

    public static function jclinit() {
        if (self::$jci_PaymentTransactionKeys) {
            return;
        }
        self::$jci_PaymentTransactionKeys = true;
    }

    public function initFields_PaymentTransactionKeys() {
        return $this;
    }
    public function jinit_PaymentTransactionKeys_1($value) {
        $this->jinit_Object_0();
        $this->initFields_PaymentTransactionKeys();
        $this->key = $value;
        return $this;
    }
    public function toString_0() {
        return $this->key;
    }
}

\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeys::jclinit();

