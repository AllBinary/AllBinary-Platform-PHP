<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\customer;

class CustomerStoreAdminUser extends \org\allbinary\business\user\modules\User {
    public static $jci_CustomerStoreAdminUser = false;

    public static function jclinit() {
        if (self::$jci_CustomerStoreAdminUser) {
            return;
        }
        self::$jci_CustomerStoreAdminUser = true;
    }

    public function initFields_CustomerStoreAdminUser() {
        return $this;
    }
    public function jinit_CustomerStoreAdminUser_0() {
        $this->jinit_User_0();
        $this->initFields_CustomerStoreAdminUser();
        return $this;
    }
    public function jinit_CustomerStoreAdminUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_CustomerStoreAdminUser();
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

\org\allbinary\business\user\modules\admin\store\customer\CustomerStoreAdminUser::jclinit();

