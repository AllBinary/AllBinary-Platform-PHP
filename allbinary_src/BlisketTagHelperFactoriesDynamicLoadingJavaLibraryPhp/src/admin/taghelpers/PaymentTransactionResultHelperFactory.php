<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PaymentTransactionResultHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_PaymentTransactionResultHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.PaymentTransactionResultHelper';
    public static $FACTORYNAME = 'PaymentTransactionResultFactory';

    public static function jclinit() {
        if (self::$jci_PaymentTransactionResultHelperFactory) {
            return;
        }
        self::$jci_PaymentTransactionResultHelperFactory = true;
    }

    public function initFields_PaymentTransactionResultHelperFactory() {
        return $this;
    }
    public function jinit_PaymentTransactionResultHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentTransactionResultHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\PaymentTransactionResultHelperFactory::jclinit();

