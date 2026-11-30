<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\customer\subscriber;

class SubscriberUser extends \org\allbinary\business\user\modules\User {
    public $subscription = null;
    public static $jci_SubscriberUser = false;

    public static function jclinit() {
        if (self::$jci_SubscriberUser) {
            return;
        }
        self::$jci_SubscriberUser = true;
    }

    public function initFields_SubscriberUser() {
        return $this;
    }
    public function jinit_SubscriberUser_0() {
        $this->jinit_User_0();
        $this->initFields_SubscriberUser();
        $this->subscription = (new \org\allbinary\business\user\subscription\Subscription())->jinit_Subscription_0();
        return $this;
    }
    public function jinit_SubscriberUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_SubscriberUser();
        $this->subscription = (new \org\allbinary\business\user\subscription\Subscription())->jinit_Subscription_0();
        return $this;
    }
    public function validateSession_1($weblisketSession) {
        parent::validateSession_1($weblisketSession);
        $this->updateSession_1($weblisketSession);
    }
    public function updateSession_1($weblisketSession) {
        $weblisketSession->setStoreName_1($this->getPermissions_0());
    }
    public function isSessionValid_0() {
        return $this->subscription->isSubscribed_0();
    }
}

\org\allbinary\business\user\modules\customer\subscriber\SubscriberUser::jclinit();

