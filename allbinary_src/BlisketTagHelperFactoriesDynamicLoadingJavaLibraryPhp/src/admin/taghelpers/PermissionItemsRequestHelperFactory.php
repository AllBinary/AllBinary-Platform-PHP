<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PermissionItemsRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_PermissionItemsRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.PermissionItemsRequestHelper';
    public static $FACTORYNAME = 'PermissionItemsRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_PermissionItemsRequestHelperFactory) {
            return;
        }
        self::$jci_PermissionItemsRequestHelperFactory = true;
    }

    public function initFields_PermissionItemsRequestHelperFactory() {
        return $this;
    }
    public function jinit_PermissionItemsRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PermissionItemsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\PermissionItemsRequestHelperFactory::jclinit();

