<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class OrderHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_OrderHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.OrderHelper';
    public static $FACTORYNAME = 'OrderHelperFactory';

    public static function jclinit() {
        if (self::$jci_OrderHelperFactory) {
            return;
        }
        self::$jci_OrderHelperFactory = true;
    }

    public function initFields_OrderHelperFactory() {
        return $this;
    }
    public function jinit_OrderHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OrderHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\OrderHelperFactory::jclinit();

