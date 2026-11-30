<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PaymentGatewayHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_PaymentGatewayHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.PaymentGatewayHelper';
    public static $FACTORYNAME = 'PaymentGatewayFactory';

    public static function jclinit() {
        if (self::$jci_PaymentGatewayHelperFactory) {
            return;
        }
        self::$jci_PaymentGatewayHelperFactory = true;
    }

    public function initFields_PaymentGatewayHelperFactory() {
        return $this;
    }
    public function jinit_PaymentGatewayHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentGatewayHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\PaymentGatewayHelperFactory::jclinit();

