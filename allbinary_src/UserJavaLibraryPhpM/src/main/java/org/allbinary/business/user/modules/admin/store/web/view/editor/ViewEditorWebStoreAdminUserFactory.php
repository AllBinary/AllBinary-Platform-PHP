<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\web\view\editor;

class ViewEditorWebStoreAdminUserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_ViewEditorWebStoreAdminUserFactory = false;

    public static function jclinit() {
        if (self::$jci_ViewEditorWebStoreAdminUserFactory) {
            return;
        }
        self::$jci_ViewEditorWebStoreAdminUserFactory = true;
    }

    public function initFields_ViewEditorWebStoreAdminUserFactory() {
        return $this;
    }
    public function jinit_ViewEditorWebStoreAdminUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ViewEditorWebStoreAdminUserFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\business\user\modules\admin\store\web\view\editor\ViewEditorWebStoreAdminUser())->jinit_ViewEditorWebStoreAdminUser_0();
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\admin\store\web\view\editor\ViewEditorWebStoreAdminUser())->jinit_ViewEditorWebStoreAdminUser_1($hashMap);
    }
}

\org\allbinary\business\user\modules\admin\store\web\view\editor\ViewEditorWebStoreAdminUserFactory::jclinit();

