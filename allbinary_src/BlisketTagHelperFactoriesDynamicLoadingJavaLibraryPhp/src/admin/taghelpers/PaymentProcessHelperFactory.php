<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PaymentProcessHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_PaymentProcessHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.PaymentProcessHelper';
    public static $FACTORYNAME = 'PaymentProcessFactory';

    public static function jclinit() {
        if (self::$jci_PaymentProcessHelperFactory) {
            return;
        }
        self::$jci_PaymentProcessHelperFactory = true;
    }

    public function initFields_PaymentProcessHelperFactory() {
        return $this;
    }
    public function jinit_PaymentProcessHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentProcessHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\PaymentProcessHelperFactory::jclinit();

