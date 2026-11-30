<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\web\workflow\editor;

class WorkflowEditorWebStoreAdminUser extends \org\allbinary\business\user\modules\User {
    public static $jci_WorkflowEditorWebStoreAdminUser = false;

    public static function jclinit() {
        if (self::$jci_WorkflowEditorWebStoreAdminUser) {
            return;
        }
        self::$jci_WorkflowEditorWebStoreAdminUser = true;
    }

    public function initFields_WorkflowEditorWebStoreAdminUser() {
        return $this;
    }
    public function jinit_WorkflowEditorWebStoreAdminUser_0() {
        $this->jinit_User_0();
        $this->initFields_WorkflowEditorWebStoreAdminUser();
        return $this;
    }
    public function jinit_WorkflowEditorWebStoreAdminUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_WorkflowEditorWebStoreAdminUser();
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

\org\allbinary\business\user\modules\admin\store\web\workflow\editor\WorkflowEditorWebStoreAdminUser::jclinit();

