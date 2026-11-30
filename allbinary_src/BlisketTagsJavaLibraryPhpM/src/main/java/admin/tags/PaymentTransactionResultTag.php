<?php
// Generated Code Do Not Modify
namespace admin\tags;

class PaymentTransactionResultTag extends \admin\tags\TableTag {
    public static $jci_PaymentTransactionResultTag = false;

    public static function jclinit() {
        if (self::$jci_PaymentTransactionResultTag) {
            return;
        }
        self::$jci_PaymentTransactionResultTag = true;
    }

    public function initFields_PaymentTransactionResultTag() {
        return $this;
    }
    public function jinit_PaymentTransactionResultTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_PaymentTransactionResultTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\PaymentTransactionResultHelperFactory())->jinit_PaymentTransactionResultHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\PaymentTransactionResultHelperFactory())->jinit_PaymentTransactionResultHelperFactory_0());
        return $this;
    }
}

\admin\tags\PaymentTransactionResultTag::jclinit();

