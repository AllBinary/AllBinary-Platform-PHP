<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BillingAddressHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_BillingAddressHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.BillingAddressHelper';
    public static $FACTORYNAME = 'BillingAddressHelperFactory';

    public static function jclinit() {
        if (self::$jci_BillingAddressHelperFactory) {
            return;
        }
        self::$jci_BillingAddressHelperFactory = true;
    }

    public function initFields_BillingAddressHelperFactory() {
        return $this;
    }
    public function jinit_BillingAddressHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BillingAddressHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\BillingAddressHelperFactory::jclinit();

