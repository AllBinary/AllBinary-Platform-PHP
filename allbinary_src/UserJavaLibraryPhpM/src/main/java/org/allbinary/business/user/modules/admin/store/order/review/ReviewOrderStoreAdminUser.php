<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\order\review;

class ReviewOrderStoreAdminUser extends \org\allbinary\business\user\modules\User {
    public static $jci_ReviewOrderStoreAdminUser = false;

    public static function jclinit() {
        if (self::$jci_ReviewOrderStoreAdminUser) {
            return;
        }
        self::$jci_ReviewOrderStoreAdminUser = true;
    }

    public function initFields_ReviewOrderStoreAdminUser() {
        return $this;
    }
    public function jinit_ReviewOrderStoreAdminUser_0() {
        $this->jinit_User_0();
        $this->initFields_ReviewOrderStoreAdminUser();
        return $this;
    }
    public function jinit_ReviewOrderStoreAdminUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_ReviewOrderStoreAdminUser();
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

\org\allbinary\business\user\modules\admin\store\order\review\ReviewOrderStoreAdminUser::jclinit();

