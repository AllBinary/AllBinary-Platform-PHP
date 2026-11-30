<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class CustomItemsRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_CustomItemsRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.CustomItemsRequestHelper';
    public static $FACTORYNAME = 'CustomItemsRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_CustomItemsRequestHelperFactory) {
            return;
        }
        self::$jci_CustomItemsRequestHelperFactory = true;
    }

    public function initFields_CustomItemsRequestHelperFactory() {
        return $this;
    }
    public function jinit_CustomItemsRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CustomItemsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\CustomItemsRequestHelperFactory::jclinit();

