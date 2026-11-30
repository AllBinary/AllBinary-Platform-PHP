<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user;

class CreateUserFactory extends \java\lang\Object_ {
    public static $jci_CreateUserFactory = false;

    public static function jclinit() {
        if (self::$jci_CreateUserFactory) {
            return;
        }
        self::$jci_CreateUserFactory = true;
    }

    public function initFields_CreateUserFactory() {
        return $this;
    }
    public function jinit_CreateUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CreateUserFactory();
        return $this;
    }
    public static function getInstance_1($hashMap) {
        if (($hashMap !== null)) {
            $roleString = $hashMap->get_1(\JS::toString_0(\org\allbinary\business\user\role\UserRoleData::$NAME));
            if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($roleString))) {
                $role = \org\allbinary\business\user\role\UserRoleB::getRole_1($roleString);
                return $role->getUserFactory_0()->getInstance_1($hashMap);
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Role Specified'));
            }
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Null HashMap'));
        }
    }
}

\org\allbinary\business\user\CreateUserFactory::jclinit();

