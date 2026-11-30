<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class ShippingHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_ShippingHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.ShippingHelper';
    public static $FACTORYNAME = 'ShippingHelperFactory';

    public static function jclinit() {
        if (self::$jci_ShippingHelperFactory) {
            return;
        }
        self::$jci_ShippingHelperFactory = true;
    }

    public function initFields_ShippingHelperFactory() {
        return $this;
    }
    public function jinit_ShippingHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ShippingHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\ShippingHelperFactory::jclinit();

