<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasketRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_BasketRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.BasketRequestHelper';
    public static $FACTORYNAME = 'BasketRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_BasketRequestHelperFactory) {
            return;
        }
        self::$jci_BasketRequestHelperFactory = true;
    }

    public function initFields_BasketRequestHelperFactory() {
        return $this;
    }
    public function jinit_BasketRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasketRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\BasketRequestHelperFactory::jclinit();

