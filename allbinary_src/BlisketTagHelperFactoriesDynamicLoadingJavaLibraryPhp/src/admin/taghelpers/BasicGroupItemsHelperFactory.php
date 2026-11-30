<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasicGroupItemsHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_BasicGroupItemsHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.BasicGroupItemsHelper';
    public static $FACTORYNAME = 'BasicGroupItemsHelperFactory';

    public static function jclinit() {
        if (self::$jci_BasicGroupItemsHelperFactory) {
            return;
        }
        self::$jci_BasicGroupItemsHelperFactory = true;
    }

    public function initFields_BasicGroupItemsHelperFactory() {
        return $this;
    }
    public function jinit_BasicGroupItemsHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicGroupItemsHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\BasicGroupItemsHelperFactory::jclinit();

