<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\customer\affiliate;

class AffiliateUser extends \org\allbinary\business\user\modules\User {
    public $affiliateSales = null;
    public static $jci_AffiliateUser = false;

    public static function jclinit() {
        if (self::$jci_AffiliateUser) {
            return;
        }
        self::$jci_AffiliateUser = true;
    }

    public function initFields_AffiliateUser() {
        return $this;
    }
    public function jinit_AffiliateUser_0() {
        $this->jinit_User_0();
        $this->initFields_AffiliateUser();
        $this->affiliateSales = (new \org\allbinary\business\advertisement\affiliate\sales\AffiliateSales())->jinit_AffiliateSales_0();
        return $this;
    }
    public function jinit_AffiliateUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_AffiliateUser();
        $this->affiliateSales = (new \org\allbinary\business\advertisement\affiliate\sales\AffiliateSales())->jinit_AffiliateSales_0();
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
        return $this->affiliateSales->isValid_0();
    }
}

\org\allbinary\business\user\modules\customer\affiliate\AffiliateUser::jclinit();

