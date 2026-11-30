<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PermissionItemsHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_PermissionItemsHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.PermissionItemsHelper';
    public static $FACTORYNAME = 'PermissionItemsHelperFactory';

    public static function jclinit() {
        if (self::$jci_PermissionItemsHelperFactory) {
            return;
        }
        self::$jci_PermissionItemsHelperFactory = true;
    }

    public function initFields_PermissionItemsHelperFactory() {
        return $this;
    }
    public function jinit_PermissionItemsHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PermissionItemsHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\PermissionItemsHelperFactory::jclinit();

