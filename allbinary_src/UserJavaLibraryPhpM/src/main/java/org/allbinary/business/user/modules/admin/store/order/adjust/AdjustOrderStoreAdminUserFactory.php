<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\order\adjust;

class AdjustOrderStoreAdminUserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_AdjustOrderStoreAdminUserFactory = false;

    public static function jclinit() {
        if (self::$jci_AdjustOrderStoreAdminUserFactory) {
            return;
        }
        self::$jci_AdjustOrderStoreAdminUserFactory = true;
    }

    public function initFields_AdjustOrderStoreAdminUserFactory() {
        return $this;
    }
    public function jinit_AdjustOrderStoreAdminUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AdjustOrderStoreAdminUserFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\business\user\modules\admin\store\order\adjust\AdjustOrderStoreAdminUser())->jinit_AdjustOrderStoreAdminUser_0();
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\admin\store\order\adjust\AdjustOrderStoreAdminUser())->jinit_AdjustOrderStoreAdminUser_1($hashMap);
    }
}

\org\allbinary\business\user\modules\admin\store\order\adjust\AdjustOrderStoreAdminUserFactory::jclinit();

