<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\order\ship;

class ShipOrderStoreAdminUser extends \org\allbinary\business\user\modules\User {
    public static $jci_ShipOrderStoreAdminUser = false;

    public static function jclinit() {
        if (self::$jci_ShipOrderStoreAdminUser) {
            return;
        }
        self::$jci_ShipOrderStoreAdminUser = true;
    }

    public function initFields_ShipOrderStoreAdminUser() {
        return $this;
    }
    public function jinit_ShipOrderStoreAdminUser_0() {
        $this->jinit_User_0();
        $this->initFields_ShipOrderStoreAdminUser();
        return $this;
    }
    public function jinit_ShipOrderStoreAdminUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_ShipOrderStoreAdminUser();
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

\org\allbinary\business\user\modules\admin\store\order\ship\ShipOrderStoreAdminUser::jclinit();

