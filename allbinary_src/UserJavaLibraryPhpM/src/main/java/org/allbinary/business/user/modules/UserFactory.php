<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules;

class UserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_UserFactory = false;

    public static function jclinit() {
        if (self::$jci_UserFactory) {
            return;
        }
        self::$jci_UserFactory = true;
    }

    public function initFields_UserFactory() {
        return $this;
    }
    public function jinit_UserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_UserFactory();
        return $this;
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\User())->jinit_User_1($hashMap);
    }
}

\org\allbinary\business\user\modules\UserFactory::jclinit();

