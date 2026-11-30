<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store;

class StoreAdminUser extends \org\allbinary\business\user\modules\User {
    public static $jci_StoreAdminUser = false;

    public static function jclinit() {
        if (self::$jci_StoreAdminUser) {
            return;
        }
        self::$jci_StoreAdminUser = true;
    }

    public function initFields_StoreAdminUser() {
        return $this;
    }
    public function jinit_StoreAdminUser_0() {
        $this->jinit_User_0();
        $this->initFields_StoreAdminUser();
        return $this;
    }
    public function jinit_StoreAdminUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_StoreAdminUser();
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

\org\allbinary\business\user\modules\admin\store\StoreAdminUser::jclinit();

