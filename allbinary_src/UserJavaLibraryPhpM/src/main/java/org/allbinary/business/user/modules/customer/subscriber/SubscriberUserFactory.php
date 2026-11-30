<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\customer\subscriber;

class SubscriberUserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_SubscriberUserFactory = false;

    public static function jclinit() {
        if (self::$jci_SubscriberUserFactory) {
            return;
        }
        self::$jci_SubscriberUserFactory = true;
    }

    public function initFields_SubscriberUserFactory() {
        return $this;
    }
    public function jinit_SubscriberUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SubscriberUserFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\business\user\modules\customer\subscriber\SubscriberUser())->jinit_SubscriberUser_0();
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\customer\subscriber\SubscriberUser())->jinit_SubscriberUser_1($hashMap);
    }
}

\org\allbinary\business\user\modules\customer\subscriber\SubscriberUserFactory::jclinit();

