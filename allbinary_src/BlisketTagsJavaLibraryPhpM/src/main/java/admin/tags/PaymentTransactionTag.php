<?php
// Generated Code Do Not Modify
namespace admin\tags;

class PaymentTransactionTag extends \admin\tags\TableTag {
    public static $jci_PaymentTransactionTag = false;

    public static function jclinit() {
        if (self::$jci_PaymentTransactionTag) {
            return;
        }
        self::$jci_PaymentTransactionTag = true;
    }

    public function initFields_PaymentTransactionTag() {
        return $this;
    }
    public function jinit_PaymentTransactionTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_PaymentTransactionTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\PaymentTransactionHelperFactory())->jinit_PaymentTransactionHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\PaymentTransactionHelperFactory())->jinit_PaymentTransactionHelperFactory_0());
        return $this;
    }
}

\admin\tags\PaymentTransactionTag::jclinit();

