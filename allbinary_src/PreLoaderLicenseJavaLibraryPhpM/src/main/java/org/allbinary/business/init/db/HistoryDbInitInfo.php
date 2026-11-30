<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init\db;

class HistoryDbInitInfo extends \org\allbinary\business\init\db\DbInitInfo {
    public static $jci_HistoryDbInitInfo = false;
    public static $INITFILE = 'historydbinitdata.dat';

    public static function jclinit() {
        if (self::$jci_HistoryDbInitInfo) {
            return;
        }
        self::$jci_HistoryDbInitInfo = true;
    }

    public function initFields_HistoryDbInitInfo() {
        return $this;
    }
    public function jinit_HistoryDbInitInfo_0() {
        $this->jinit_DbInitInfo_2(self::$INITFILE, true);
        $this->initFields_HistoryDbInitInfo();
        return $this;
    }
    public function jinit_HistoryDbInitInfo_1($read) {
        $this->jinit_DbInitInfo_2(self::$INITFILE, $read);
        $this->initFields_HistoryDbInitInfo();
        return $this;
    }
}

\org\allbinary\business\init\db\HistoryDbInitInfo::jclinit();

