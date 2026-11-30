<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin;

class AdminUserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_AdminUserFactory = false;

    public static function jclinit() {
        if (self::$jci_AdminUserFactory) {
            return;
        }
        self::$jci_AdminUserFactory = true;
    }

    public function initFields_AdminUserFactory() {
        return $this;
    }
    public function jinit_AdminUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AdminUserFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\business\user\modules\admin\AdminUser())->jinit_AdminUser_0();
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\admin\AdminUser())->jinit_AdminUser_1($hashMap);
    }
}

\org\allbinary\business\user\modules\admin\AdminUserFactory::jclinit();

