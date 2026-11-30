<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\order\ship;

class ShipOrderStoreAdminUserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_ShipOrderStoreAdminUserFactory = false;

    public static function jclinit() {
        if (self::$jci_ShipOrderStoreAdminUserFactory) {
            return;
        }
        self::$jci_ShipOrderStoreAdminUserFactory = true;
    }

    public function initFields_ShipOrderStoreAdminUserFactory() {
        return $this;
    }
    public function jinit_ShipOrderStoreAdminUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ShipOrderStoreAdminUserFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\business\user\modules\admin\store\order\ship\ShipOrderStoreAdminUser())->jinit_ShipOrderStoreAdminUser_0();
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\admin\store\order\ship\ShipOrderStoreAdminUser())->jinit_ShipOrderStoreAdminUser_1($hashMap);
    }
}

\org\allbinary\business\user\modules\admin\store\order\ship\ShipOrderStoreAdminUserFactory::jclinit();

