<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PaymentHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_PaymentHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.PaymentHelper';
    public static $FACTORYNAME = 'PaymentHelperFactory';

    public static function jclinit() {
        if (self::$jci_PaymentHelperFactory) {
            return;
        }
        self::$jci_PaymentHelperFactory = true;
    }

    public function initFields_PaymentHelperFactory() {
        return $this;
    }
    public function jinit_PaymentHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\PaymentHelperFactory::jclinit();

