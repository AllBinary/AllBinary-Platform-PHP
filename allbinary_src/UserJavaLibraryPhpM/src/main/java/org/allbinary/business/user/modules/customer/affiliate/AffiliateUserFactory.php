<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\customer\affiliate;

class AffiliateUserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_AffiliateUserFactory = false;

    public static function jclinit() {
        if (self::$jci_AffiliateUserFactory) {
            return;
        }
        self::$jci_AffiliateUserFactory = true;
    }

    public function initFields_AffiliateUserFactory() {
        return $this;
    }
    public function jinit_AffiliateUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AffiliateUserFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\business\user\modules\customer\affiliate\AffiliateUser())->jinit_AffiliateUser_0();
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\customer\affiliate\AffiliateUser())->jinit_AffiliateUser_1($hashMap);
    }
}

\org\allbinary\business\user\modules\customer\affiliate\AffiliateUserFactory::jclinit();

