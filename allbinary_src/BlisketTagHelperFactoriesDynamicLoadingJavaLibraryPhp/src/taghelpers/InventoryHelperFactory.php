<?php
// Generated Code Do Not Modify
namespace taghelpers;

class InventoryHelperFactory extends \java\lang\Object_ {
    public static $jci_InventoryHelperFactory = false;
    public static $CLASSNAME = 'taghelpers.InventoryHelper';
    public static $FACTORYNAME = 'taghelpers.InventoryHelperFactory';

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
    public static function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\taghelpers\InventoryHelperFactory::jclinit();

