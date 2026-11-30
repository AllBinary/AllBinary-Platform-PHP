<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasketHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_BasketHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.BasketHelper';
    public static $FACTORYNAME = 'BasketHelperFactory';

    public static function jclinit() {
        if (self::$jci_BasketHelperFactory) {
            return;
        }
        self::$jci_BasketHelperFactory = true;
    }

    public function initFields_BasketHelperFactory() {
        return $this;
    }
    public function jinit_BasketHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasketHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\BasketHelperFactory::jclinit();

