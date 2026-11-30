<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class ShippingAddressHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_ShippingAddressHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.ShippingAddressHelper';
    public static $FACTORYNAME = 'ShippingAddressHelperFactory';

    public static function jclinit() {
        if (self::$jci_ShippingAddressHelperFactory) {
            return;
        }
        self::$jci_ShippingAddressHelperFactory = true;
    }

    public function initFields_ShippingAddressHelperFactory() {
        return $this;
    }
    public function jinit_ShippingAddressHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ShippingAddressHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\ShippingAddressHelperFactory::jclinit();

