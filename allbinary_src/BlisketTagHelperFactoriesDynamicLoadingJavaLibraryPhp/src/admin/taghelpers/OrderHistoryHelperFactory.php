<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class OrderHistoryHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_OrderHistoryHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.OrderHistoryHelper';
    public static $FACTORYNAME = 'OrderHistoryHelperFactory';

    public static function jclinit() {
        if (self::$jci_OrderHistoryHelperFactory) {
            return;
        }
        self::$jci_OrderHistoryHelperFactory = true;
    }

    public function initFields_OrderHistoryHelperFactory() {
        return $this;
    }
    public function jinit_OrderHistoryHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OrderHistoryHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\OrderHistoryHelperFactory::jclinit();

