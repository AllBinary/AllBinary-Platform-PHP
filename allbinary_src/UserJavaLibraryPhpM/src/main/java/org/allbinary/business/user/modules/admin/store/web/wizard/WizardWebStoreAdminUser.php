<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\web\wizard;

class WizardWebStoreAdminUser extends \org\allbinary\business\user\modules\User {
    public static $jci_WizardWebStoreAdminUser = false;

    public static function jclinit() {
        if (self::$jci_WizardWebStoreAdminUser) {
            return;
        }
        self::$jci_WizardWebStoreAdminUser = true;
    }

    public function initFields_WizardWebStoreAdminUser() {
        return $this;
    }
    public function jinit_WizardWebStoreAdminUser_0() {
        $this->jinit_User_0();
        $this->initFields_WizardWebStoreAdminUser();
        return $this;
    }
    public function jinit_WizardWebStoreAdminUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_WizardWebStoreAdminUser();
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

\org\allbinary\business\user\modules\admin\store\web\wizard\WizardWebStoreAdminUser::jclinit();

