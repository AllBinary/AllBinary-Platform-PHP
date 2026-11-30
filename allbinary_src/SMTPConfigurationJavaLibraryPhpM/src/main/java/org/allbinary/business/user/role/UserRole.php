<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\role;

class UserRole extends \java\lang\Object_ implements \java\io\Serializable {
    public $basicUserRole = null;
    public $userFactoryInterface = null;
    public static $jci_UserRole = false;

    public static function jclinit() {
        if (self::$jci_UserRole) {
            return;
        }
        self::$jci_UserRole = true;
    }

    public function initFields_UserRole() {
        return $this;
    }
    public function jinit_UserRole_2($aBasicUserRole, $aUserFactoryInterface) {
        $this->jinit_Object_0();
        $this->initFields_UserRole();
        $this->basicUserRole = $aBasicUserRole;
        $this->userFactoryInterface = $aUserFactoryInterface;
        return $this;
    }
    public function toString_0() {
        return $this->basicUserRole->toString_0();
    }
    public function getBasicUserRole_0() {
        return $this->basicUserRole;
    }
    public function getUserFactory_0() {
        return $this->userFactoryInterface;
    }
    public function getSessionTimeout_0() {
        return $this->basicUserRole->getSessionTimeout_0();
    }
    public function getSessionInactivityTimeout_0() {
        return $this->basicUserRole->getSessionInactivityTimeout_0();
    }
}

\org\allbinary\business\user\role\UserRole::jclinit();

