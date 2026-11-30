<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PaymentTransactionHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_PaymentTransactionHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.PaymentTransactionHelper';
    public static $FACTORYNAME = 'PaymentTransactionFactory';

    public static function jclinit() {
        if (self::$jci_PaymentTransactionHelperFactory) {
            return;
        }
        self::$jci_PaymentTransactionHelperFactory = true;
    }

    public function initFields_PaymentTransactionHelperFactory() {
        return $this;
    }
    public function jinit_PaymentTransactionHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentTransactionHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\PaymentTransactionHelperFactory::jclinit();

