<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\web\wizard;

class WizardWebStoreAdminUserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_WizardWebStoreAdminUserFactory = false;

    public static function jclinit() {
        if (self::$jci_WizardWebStoreAdminUserFactory) {
            return;
        }
        self::$jci_WizardWebStoreAdminUserFactory = true;
    }

    public function initFields_WizardWebStoreAdminUserFactory() {
        return $this;
    }
    public function jinit_WizardWebStoreAdminUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_WizardWebStoreAdminUserFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\business\user\modules\admin\store\web\wizard\WizardWebStoreAdminUser())->jinit_WizardWebStoreAdminUser_0();
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\admin\store\web\wizard\WizardWebStoreAdminUser())->jinit_WizardWebStoreAdminUser_1($hashMap);
    }
}

\org\allbinary\business\user\modules\admin\store\web\wizard\WizardWebStoreAdminUserFactory::jclinit();

