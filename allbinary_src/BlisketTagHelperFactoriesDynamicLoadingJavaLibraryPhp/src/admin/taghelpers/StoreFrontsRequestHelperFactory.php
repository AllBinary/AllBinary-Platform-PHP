<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class StoreFrontsRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_StoreFrontsRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.StoreFrontsRequestHelper';
    public static $FACTORYNAME = 'StoreFrontsRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_StoreFrontsRequestHelperFactory) {
            return;
        }
        self::$jci_StoreFrontsRequestHelperFactory = true;
    }

    public function initFields_StoreFrontsRequestHelperFactory() {
        return $this;
    }
    public function jinit_StoreFrontsRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\StoreFrontsRequestHelperFactory::jclinit();

