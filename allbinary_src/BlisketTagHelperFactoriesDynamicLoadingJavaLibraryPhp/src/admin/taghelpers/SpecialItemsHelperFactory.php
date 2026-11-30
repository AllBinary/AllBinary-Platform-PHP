<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class SpecialItemsHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_SpecialItemsHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.SpecialItemsHelper';
    public static $FACTORYNAME = 'SpecialItemsHelperFactory';

    public static function jclinit() {
        if (self::$jci_SpecialItemsHelperFactory) {
            return;
        }
        self::$jci_SpecialItemsHelperFactory = true;
    }

    public function initFields_SpecialItemsHelperFactory() {
        return $this;
    }
    public function jinit_SpecialItemsHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SpecialItemsHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\SpecialItemsHelperFactory::jclinit();

