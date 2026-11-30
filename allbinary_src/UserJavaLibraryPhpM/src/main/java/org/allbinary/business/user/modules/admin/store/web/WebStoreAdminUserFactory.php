<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\web;

class WebStoreAdminUserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_WebStoreAdminUserFactory = false;

    public static function jclinit() {
        if (self::$jci_WebStoreAdminUserFactory) {
            return;
        }
        self::$jci_WebStoreAdminUserFactory = true;
    }

    public function initFields_WebStoreAdminUserFactory() {
        return $this;
    }
    public function jinit_WebStoreAdminUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_WebStoreAdminUserFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\business\user\modules\admin\store\web\WebStoreAdminUser())->jinit_WebStoreAdminUser_0();
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\admin\store\web\WebStoreAdminUser())->jinit_WebStoreAdminUser_1($hashMap);
    }
}

\org\allbinary\business\user\modules\admin\store\web\WebStoreAdminUserFactory::jclinit();

