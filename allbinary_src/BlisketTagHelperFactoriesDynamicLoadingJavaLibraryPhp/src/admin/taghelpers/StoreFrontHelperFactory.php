<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class StoreFrontHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_StoreFrontHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.StoreFrontHelper';
    public static $FACTORYNAME = 'StoreFrontHelperFactory';

    public static function jclinit() {
        if (self::$jci_StoreFrontHelperFactory) {
            return;
        }
        self::$jci_StoreFrontHelperFactory = true;
    }

    public function initFields_StoreFrontHelperFactory() {
        return $this;
    }
    public function jinit_StoreFrontHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\StoreFrontHelperFactory::jclinit();

