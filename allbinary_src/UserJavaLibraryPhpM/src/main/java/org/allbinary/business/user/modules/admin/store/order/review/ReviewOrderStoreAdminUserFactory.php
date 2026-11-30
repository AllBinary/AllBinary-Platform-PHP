<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\order\review;

class ReviewOrderStoreAdminUserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_ReviewOrderStoreAdminUserFactory = false;

    public static function jclinit() {
        if (self::$jci_ReviewOrderStoreAdminUserFactory) {
            return;
        }
        self::$jci_ReviewOrderStoreAdminUserFactory = true;
    }

    public function initFields_ReviewOrderStoreAdminUserFactory() {
        return $this;
    }
    public function jinit_ReviewOrderStoreAdminUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ReviewOrderStoreAdminUserFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\business\user\modules\admin\store\order\review\ReviewOrderStoreAdminUser())->jinit_ReviewOrderStoreAdminUser_0();
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\admin\store\order\review\ReviewOrderStoreAdminUser())->jinit_ReviewOrderStoreAdminUser_1($hashMap);
    }
}

\org\allbinary\business\user\modules\admin\store\order\review\ReviewOrderStoreAdminUserFactory::jclinit();

