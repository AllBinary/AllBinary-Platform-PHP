<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class InventoryHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_InventoryHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.InventoryHelper';
    public static $FACTORYNAME = 'InventoryHelperFactory';

    public static function jclinit() {
        if (self::$jci_InventoryHelperFactory) {
            return;
        }
        self::$jci_InventoryHelperFactory = true;
    }

    public function initFields_InventoryHelperFactory() {
        return $this;
    }
    public function jinit_InventoryHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InventoryHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\InventoryHelperFactory::jclinit();

