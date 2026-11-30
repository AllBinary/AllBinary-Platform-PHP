<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\role;

class BasicUserRoles extends \java\lang\Object_ {
    public $roleVector = null;
    public static $jci_BasicUserRoles = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicUserRoles) {
            return;
        }
        self::$jci_BasicUserRoles = true;
        self::$instance = (new \org\allbinary\business\user\role\BasicUserRoles())->jinit_BasicUserRoles_0();
    }

    public function initFields_BasicUserRoles() {
        $this->roleVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_BasicUserRoles_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicUserRoles();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getRole_1($role) {
        $roleVector = $this->getAll_0();
        $size = $roleVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $userRole = $roleVector->get_1($index);
            if ((\JS::compareTo_1($role, $userRole->toString_0()) == 0)) {
                return $userRole;
            }
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Unable to get role - Unknown Role'));
    }
    public function getAll_0() {
        return $this->roleVector;
    }
}

\org\allbinary\business\user\role\BasicUserRoles::jclinit();

