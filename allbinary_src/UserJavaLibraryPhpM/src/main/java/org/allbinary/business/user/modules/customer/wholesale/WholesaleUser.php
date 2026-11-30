<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\customer\wholesale;

class WholesaleUser extends \org\allbinary\business\user\modules\User {
    public static $jci_WholesaleUser = false;

    public static function jclinit() {
        if (self::$jci_WholesaleUser) {
            return;
        }
        self::$jci_WholesaleUser = true;
    }

    public function initFields_WholesaleUser() {
        return $this;
    }
    public function jinit_WholesaleUser_0() {
        $this->jinit_User_0();
        $this->initFields_WholesaleUser();
        return $this;
    }
    public function jinit_WholesaleUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_WholesaleUser();
        return $this;
    }
    public function validateSession_1($weblisketSession) {
        parent::validateSession_1($weblisketSession);
        $this->updateSession_1($weblisketSession);
    }
    public function updateSession_1($weblisketSession) {
        $weblisketSession->setStoreName_1($this->getPermissions_0());
    }
}

\org\allbinary\business\user\modules\customer\wholesale\WholesaleUser::jclinit();

