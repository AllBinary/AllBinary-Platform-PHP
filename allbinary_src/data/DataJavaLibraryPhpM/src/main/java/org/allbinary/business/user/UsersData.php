<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user;

class UsersData extends \java\lang\Object_ {
    public static $jci_UsersData = false;
    public static $NAME = 'USERS_NAME';

    public static function jclinit() {
        if (self::$jci_UsersData) {
            return;
        }
        self::$jci_UsersData = true;
    }

    public function initFields_UsersData() {
        return $this;
    }
    public function jinit_UsersData_0() {
        $this->jinit_Object_0();
        $this->initFields_UsersData();
        return $this;
    }
}

\org\allbinary\business\user\UsersData::jclinit();

