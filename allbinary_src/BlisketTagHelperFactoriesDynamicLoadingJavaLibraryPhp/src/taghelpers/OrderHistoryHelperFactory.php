<?php
// Generated Code Do Not Modify
namespace taghelpers;

class OrderHistoryHelperFactory extends \java\lang\Object_ {
    public static $jci_OrderHistoryHelperFactory = false;
    public static $CLASSNAME = 'taghelpers.OrderHistoryHelper';
    public static $FACTORYNAME = 'taghelpers.OrderHistoryHelperFactory';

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
    public static function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\taghelpers\OrderHistoryHelperFactory::jclinit();

