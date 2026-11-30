<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\role;

class UserRoleB extends \org\allbinary\business\user\role\UserRole {
    public static $jci_UserRoleB = false;
    public static $roleVector = null;

    public static function jclinit() {
        if (self::$jci_UserRoleB) {
            return;
        }
        self::$jci_UserRoleB = true;
        self::$roleVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
    }

    public function initFields_UserRoleB() {
        return $this;
    }
    public function jinit_UserRoleB_2($aBasicUserRole, $aUserFactoryInterface) {
        $this->jinit_UserRole_2($aBasicUserRole, $aUserFactoryInterface);
        $this->initFields_UserRoleB();
        self::$roleVector->add_1($this);
        return $this;
    }
    public static function getRole_1($role) {
        \org\allbinary\business\user\role\UserRoleFactory::getInstance_0();
        if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($role))) {
            $roleVector = \org\allbinary\business\user\role\UserRoleB::getAll_0();
            $size = $roleVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $userRole = $roleVector->get_1($index);
                if ((\JS::compareTo_1($role, $userRole->toString_0()) == 0)) {
                    return $userRole;
                }
            }
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Unable to get role - Unknown Role = ' . \JR::s($role))));
    }
    public static function getAll_0() {
        \org\allbinary\business\user\role\UserRoleFactory::getInstance_0();
        return self::$roleVector;
    }
}

\org\allbinary\business\user\role\UserRoleB::jclinit();

