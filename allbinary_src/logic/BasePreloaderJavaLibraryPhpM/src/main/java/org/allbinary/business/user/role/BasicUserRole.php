<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\role;

class BasicUserRole extends \java\lang\Object_ implements \java\io\Serializable {
    public $m_int_RoleId = 0;
    public $role = null;
    public $displayValue = null;
    public $sessionTimeout = 0;
    public $sessionInactivityTimeout = 0;
    public static $jci_BasicUserRole = false;

    public static function jclinit() {
        if (self::$jci_BasicUserRole) {
            return;
        }
        self::$jci_BasicUserRole = true;
    }

    public function initFields_BasicUserRole() {
        return $this;
    }
    public function jinit_BasicUserRole_4($aRole, $a_int_RoleId, $aSessionTimeout, $aSessionInactivityTimeout) {
        $this->jinit_BasicUserRole_5($aRole, $aRole, $a_int_RoleId, $aSessionTimeout, $aSessionInactivityTimeout);
        return $this;
    }
    public function jinit_BasicUserRole_5($aRole, $aDisplayValue, $a_int_RoleId, $aSessionTimeout, $aSessionInactivityTimeout) {
        $this->jinit_Object_0();
        $this->initFields_BasicUserRole();
        $this->m_int_RoleId = $a_int_RoleId;
        $this->role = $aRole;
        $this->displayValue = $aDisplayValue;
        $this->sessionTimeout = $aSessionTimeout;
        $this->sessionInactivityTimeout = $aSessionInactivityTimeout;
        \org\allbinary\business\user\role\BasicUserRoles::getInstance_0()->roleVector->add_1($this);
        return $this;
    }
    public function getRoleId_0() {
        return $this->m_int_RoleId;
    }
    public function getRole_0() {
        return $this->role;
    }
    public function getSessionTimeout_0() {
        return $this->sessionTimeout;
    }
    public function getSessionInactivityTimeout_0() {
        return $this->sessionInactivityTimeout;
    }
    public function equals_1($basicUserRole) {
        if (($this->getRoleId_0() == $basicUserRole->getRoleId_0())) {
            return true;
        }
        return false;
    }
    public function toString_0() {
        return $this->getRole_0();
    }
}

\org\allbinary\business\user\role\BasicUserRole::jclinit();

