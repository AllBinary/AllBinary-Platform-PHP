<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\transaction;

class PaymentTransactionData extends \java\lang\Object_ {
    public static $jci_PaymentTransactionData = false;
    public static $NAME = 'PAYMENTTRANSACTION_NAME';

    public static function jclinit() {
        if (self::$jci_PaymentTransactionData) {
            return;
        }
        self::$jci_PaymentTransactionData = true;
    }

    public function initFields_PaymentTransactionData() {
        return $this;
    }
    public function jinit_PaymentTransactionData_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentTransactionData();
        return $this;
    }
}

\org\allbinary\business\user\commerce\money\payment\transaction\PaymentTransactionData::jclinit();

