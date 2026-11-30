<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\product;

class ProductStoreAdminUserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_ProductStoreAdminUserFactory = false;

    public static function jclinit() {
        if (self::$jci_ProductStoreAdminUserFactory) {
            return;
        }
        self::$jci_ProductStoreAdminUserFactory = true;
    }

    public function initFields_ProductStoreAdminUserFactory() {
        return $this;
    }
    public function jinit_ProductStoreAdminUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ProductStoreAdminUserFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\business\user\modules\admin\store\product\ProductStoreAdminUser())->jinit_ProductStoreAdminUser_0();
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\admin\store\product\ProductStoreAdminUser())->jinit_ProductStoreAdminUser_1($hashMap);
    }
}

\org\allbinary\business\user\modules\admin\store\product\ProductStoreAdminUserFactory::jclinit();

