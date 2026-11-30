<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class OrderHistoryRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_OrderHistoryRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.OrderHistoryRequestHelper';
    public static $FACTORYNAME = 'OrderHistoryRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_OrderHistoryRequestHelperFactory) {
            return;
        }
        self::$jci_OrderHistoryRequestHelperFactory = true;
    }

    public function initFields_OrderHistoryRequestHelperFactory() {
        return $this;
    }
    public function jinit_OrderHistoryRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OrderHistoryRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\OrderHistoryRequestHelperFactory::jclinit();

