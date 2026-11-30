<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init\db;

class LogDbInitInfo extends \org\allbinary\business\init\db\DbInitInfo {
    public static $jci_LogDbInitInfo = false;
    public static $INITFILE = 'logdbinitdata.dat';

    public static function jclinit() {
        if (self::$jci_LogDbInitInfo) {
            return;
        }
        self::$jci_LogDbInitInfo = true;
    }

    public function initFields_LogDbInitInfo() {
        return $this;
    }
    public function jinit_LogDbInitInfo_0() {
        $this->jinit_DbInitInfo_2(self::$INITFILE, true);
        $this->initFields_LogDbInitInfo();
        return $this;
    }
    public function jinit_LogDbInitInfo_1($read) {
        $this->jinit_DbInitInfo_2(self::$INITFILE, $read);
        $this->initFields_LogDbInitInfo();
        return $this;
    }
}

\org\allbinary\business\init\db\LogDbInitInfo::jclinit();

