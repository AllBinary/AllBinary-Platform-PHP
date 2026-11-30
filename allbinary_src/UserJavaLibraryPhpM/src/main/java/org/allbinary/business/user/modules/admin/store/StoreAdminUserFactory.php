<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store;

class StoreAdminUserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_StoreAdminUserFactory = false;

    public static function jclinit() {
        if (self::$jci_StoreAdminUserFactory) {
            return;
        }
        self::$jci_StoreAdminUserFactory = true;
    }

    public function initFields_StoreAdminUserFactory() {
        return $this;
    }
    public function jinit_StoreAdminUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreAdminUserFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\business\user\modules\admin\store\StoreAdminUser())->jinit_StoreAdminUser_0();
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\admin\store\StoreAdminUser())->jinit_StoreAdminUser_1($hashMap);
    }
}

\org\allbinary\business\user\modules\admin\store\StoreAdminUserFactory::jclinit();

