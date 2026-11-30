<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\order;

class OrderStoreAdminUser extends \org\allbinary\business\user\modules\User {
    public static $jci_OrderStoreAdminUser = false;

    public static function jclinit() {
        if (self::$jci_OrderStoreAdminUser) {
            return;
        }
        self::$jci_OrderStoreAdminUser = true;
    }

    public function initFields_OrderStoreAdminUser() {
        return $this;
    }
    public function jinit_OrderStoreAdminUser_0() {
        $this->jinit_User_0();
        $this->initFields_OrderStoreAdminUser();
        return $this;
    }
    public function jinit_OrderStoreAdminUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_OrderStoreAdminUser();
        return $this;
    }
    public function validateSession_1($weblisketSession) {
        parent::validateSession_1($weblisketSession);
        $this->updateSession_1($weblisketSession);
    }
    public function updateSession_1($weblisketSession) {
        $weblisketSession->setStoreName_1($this->getPermissions_0());
    }
}

\org\allbinary\business\user\modules\admin\store\order\OrderStoreAdminUser::jclinit();

