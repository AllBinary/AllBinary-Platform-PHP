<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\subscription;

class Subscription extends \java\lang\Object_ {
    public static $jci_Subscription = false;

    public static function jclinit() {
        if (self::$jci_Subscription) {
            return;
        }
        self::$jci_Subscription = true;
    }

    public function initFields_Subscription() {
        return $this;
    }
    public function jinit_Subscription_0() {
        $this->jinit_Object_0();
        $this->initFields_Subscription();
        return $this;
    }
    public function isSubscribed_0() {
        return true;
    }
}

\org\allbinary\business\user\subscription\Subscription::jclinit();

