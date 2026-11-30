<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin;

class AdminUser extends \org\allbinary\business\user\modules\User {
    public static $jci_AdminUser = false;

    public static function jclinit() {
        if (self::$jci_AdminUser) {
            return;
        }
        self::$jci_AdminUser = true;
    }

    public function initFields_AdminUser() {
        return $this;
    }
    public function jinit_AdminUser_0() {
        $this->jinit_User_0();
        $this->initFields_AdminUser();
        return $this;
    }
    public function jinit_AdminUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_AdminUser();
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

\org\allbinary\business\user\modules\admin\AdminUser::jclinit();

