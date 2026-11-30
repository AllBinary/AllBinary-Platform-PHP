<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\web\workflow\editor;

class WorkflowEditorWebStoreAdminUserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_WorkflowEditorWebStoreAdminUserFactory = false;

    public static function jclinit() {
        if (self::$jci_WorkflowEditorWebStoreAdminUserFactory) {
            return;
        }
        self::$jci_WorkflowEditorWebStoreAdminUserFactory = true;
    }

    public function initFields_WorkflowEditorWebStoreAdminUserFactory() {
        return $this;
    }
    public function jinit_WorkflowEditorWebStoreAdminUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_WorkflowEditorWebStoreAdminUserFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\business\user\modules\admin\store\web\workflow\editor\WorkflowEditorWebStoreAdminUser())->jinit_WorkflowEditorWebStoreAdminUser_0();
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\admin\store\web\workflow\editor\WorkflowEditorWebStoreAdminUser())->jinit_WorkflowEditorWebStoreAdminUser_1($hashMap);
    }
}

\org\allbinary\business\user\modules\admin\store\web\workflow\editor\WorkflowEditorWebStoreAdminUserFactory::jclinit();

