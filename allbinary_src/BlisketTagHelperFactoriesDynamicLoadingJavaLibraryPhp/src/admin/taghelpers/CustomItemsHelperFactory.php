<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class CustomItemsHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_CustomItemsHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.CustomItemsHelper';
    public static $FACTORYNAME = 'CustomItemselperFactory';

    public static function jclinit() {
        if (self::$jci_CustomItemsHelperFactory) {
            return;
        }
        self::$jci_CustomItemsHelperFactory = true;
    }

    public function initFields_CustomItemsHelperFactory() {
        return $this;
    }
    public function jinit_CustomItemsHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CustomItemsHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\CustomItemsHelperFactory::jclinit();

