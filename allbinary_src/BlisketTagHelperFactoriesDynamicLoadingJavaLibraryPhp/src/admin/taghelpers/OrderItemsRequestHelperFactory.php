<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class OrderItemsRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_OrderItemsRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.OrderItemsRequestHelper';
    public static $FACTORYNAME = 'OrderItemsRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_OrderItemsRequestHelperFactory) {
            return;
        }
        self::$jci_OrderItemsRequestHelperFactory = true;
    }

    public function initFields_OrderItemsRequestHelperFactory() {
        return $this;
    }
    public function jinit_OrderItemsRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OrderItemsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\OrderItemsRequestHelperFactory::jclinit();

