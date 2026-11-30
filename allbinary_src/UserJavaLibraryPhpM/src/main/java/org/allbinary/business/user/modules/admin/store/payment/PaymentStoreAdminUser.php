<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\payment;

class PaymentStoreAdminUser extends \org\allbinary\business\user\modules\User {
    public static $jci_PaymentStoreAdminUser = false;

    public static function jclinit() {
        if (self::$jci_PaymentStoreAdminUser) {
            return;
        }
        self::$jci_PaymentStoreAdminUser = true;
    }

    public function initFields_PaymentStoreAdminUser() {
        return $this;
    }
    public function jinit_PaymentStoreAdminUser_0() {
        $this->jinit_User_0();
        $this->initFields_PaymentStoreAdminUser();
        return $this;
    }
    public function jinit_PaymentStoreAdminUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_PaymentStoreAdminUser();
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

\org\allbinary\business\user\modules\admin\store\payment\PaymentStoreAdminUser::jclinit();

