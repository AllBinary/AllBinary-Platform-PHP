<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\web;

class WebStoreAdminUser extends \org\allbinary\business\user\modules\User {
    public static $jci_WebStoreAdminUser = false;

    public static function jclinit() {
        if (self::$jci_WebStoreAdminUser) {
            return;
        }
        self::$jci_WebStoreAdminUser = true;
    }

    public function initFields_WebStoreAdminUser() {
        return $this;
    }
    public function jinit_WebStoreAdminUser_0() {
        $this->jinit_User_0();
        $this->initFields_WebStoreAdminUser();
        return $this;
    }
    public function jinit_WebStoreAdminUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_WebStoreAdminUser();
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

\org\allbinary\business\user\modules\admin\store\web\WebStoreAdminUser::jclinit();

