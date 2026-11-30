<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class SpecialItemsRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_SpecialItemsRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.SpecialItemsRequestHelper';
    public static $FACTORYNAME = 'SpecialItemsRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_SpecialItemsRequestHelperFactory) {
            return;
        }
        self::$jci_SpecialItemsRequestHelperFactory = true;
    }

    public function initFields_SpecialItemsRequestHelperFactory() {
        return $this;
    }
    public function jinit_SpecialItemsRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SpecialItemsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\SpecialItemsRequestHelperFactory::jclinit();

