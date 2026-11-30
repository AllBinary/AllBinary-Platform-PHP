<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\web\view\editor;

class ViewEditorWebStoreAdminUser extends \org\allbinary\business\user\modules\User {
    public static $jci_ViewEditorWebStoreAdminUser = false;

    public static function jclinit() {
        if (self::$jci_ViewEditorWebStoreAdminUser) {
            return;
        }
        self::$jci_ViewEditorWebStoreAdminUser = true;
    }

    public function initFields_ViewEditorWebStoreAdminUser() {
        return $this;
    }
    public function jinit_ViewEditorWebStoreAdminUser_0() {
        $this->jinit_User_0();
        $this->initFields_ViewEditorWebStoreAdminUser();
        return $this;
    }
    public function jinit_ViewEditorWebStoreAdminUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_ViewEditorWebStoreAdminUser();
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

\org\allbinary\business\user\modules\admin\store\web\view\editor\ViewEditorWebStoreAdminUser::jclinit();

