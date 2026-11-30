<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\order;

class OrderStoreAdminUserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_OrderStoreAdminUserFactory = false;

    public static function jclinit() {
        if (self::$jci_OrderStoreAdminUserFactory) {
            return;
        }
        self::$jci_OrderStoreAdminUserFactory = true;
    }

    public function initFields_OrderStoreAdminUserFactory() {
        return $this;
    }
    public function jinit_OrderStoreAdminUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OrderStoreAdminUserFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\business\user\modules\admin\store\order\OrderStoreAdminUser())->jinit_OrderStoreAdminUser_0();
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\admin\store\order\OrderStoreAdminUser())->jinit_OrderStoreAdminUser_1($hashMap);
    }
}

\org\allbinary\business\user\modules\admin\store\order\OrderStoreAdminUserFactory::jclinit();

