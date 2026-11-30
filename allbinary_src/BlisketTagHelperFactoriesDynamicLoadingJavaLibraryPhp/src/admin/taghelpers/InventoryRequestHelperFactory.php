<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class InventoryRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_InventoryRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.InventoryRequestHelper';
    public static $FACTORYNAME = 'InventoryRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_InventoryRequestHelperFactory) {
            return;
        }
        self::$jci_InventoryRequestHelperFactory = true;
    }

    public function initFields_InventoryRequestHelperFactory() {
        return $this;
    }
    public function jinit_InventoryRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InventoryRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\InventoryRequestHelperFactory::jclinit();

