<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init\db;

class UserDbInitInfo extends \org\allbinary\business\init\db\DbInitInfo {
    public static $jci_UserDbInitInfo = false;

    public static function jclinit() {
        if (self::$jci_UserDbInitInfo) {
            return;
        }
        self::$jci_UserDbInitInfo = true;
    }

    public function initFields_UserDbInitInfo() {
        return $this;
    }
    public function jinit_UserDbInitInfo_0() {
        $this->jinit_DbInitInfo_2(null, false);
        $this->initFields_UserDbInitInfo();
        return $this;
    }
    public function jinit_UserDbInitInfo_1($read) {
        $this->jinit_DbInitInfo_2(null, false);
        $this->initFields_UserDbInitInfo();
        return $this;
    }
}

\org\allbinary\business\init\db\UserDbInitInfo::jclinit();

