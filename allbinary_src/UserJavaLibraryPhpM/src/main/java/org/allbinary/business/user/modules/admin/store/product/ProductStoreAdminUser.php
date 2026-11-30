<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\store\product;

class ProductStoreAdminUser extends \org\allbinary\business\user\modules\User {
    public static $jci_ProductStoreAdminUser = false;

    public static function jclinit() {
        if (self::$jci_ProductStoreAdminUser) {
            return;
        }
        self::$jci_ProductStoreAdminUser = true;
    }

    public function initFields_ProductStoreAdminUser() {
        return $this;
    }
    public function jinit_ProductStoreAdminUser_0() {
        $this->jinit_User_0();
        $this->initFields_ProductStoreAdminUser();
        return $this;
    }
    public function jinit_ProductStoreAdminUser_1($userHashMap) {
        $this->jinit_User_1($userHashMap);
        $this->initFields_ProductStoreAdminUser();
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

\org\allbinary\business\user\modules\admin\store\product\ProductStoreAdminUser::jclinit();

