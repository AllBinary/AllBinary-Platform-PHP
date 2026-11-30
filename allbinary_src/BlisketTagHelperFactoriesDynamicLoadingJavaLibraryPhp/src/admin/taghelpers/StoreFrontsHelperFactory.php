<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class StoreFrontsHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_StoreFrontsHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.StoreFrontsHelper';
    public static $FACTORYNAME = 'StoreFrontsHelperFactory';

    public static function jclinit() {
        if (self::$jci_StoreFrontsHelperFactory) {
            return;
        }
        self::$jci_StoreFrontsHelperFactory = true;
    }

    public function initFields_StoreFrontsHelperFactory() {
        return $this;
    }
    public function jinit_StoreFrontsHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontsHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\StoreFrontsHelperFactory::jclinit();

