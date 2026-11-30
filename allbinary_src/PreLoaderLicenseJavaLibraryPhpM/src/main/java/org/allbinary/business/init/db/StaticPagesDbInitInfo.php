<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init\db;

class StaticPagesDbInitInfo extends \org\allbinary\business\init\db\DbInitInfo {
    public static $jci_StaticPagesDbInitInfo = false;
    public static $INITFILE = 'staticpagesbinitdata.dat';

    public static function jclinit() {
        if (self::$jci_StaticPagesDbInitInfo) {
            return;
        }
        self::$jci_StaticPagesDbInitInfo = true;
    }

    public function initFields_StaticPagesDbInitInfo() {
        return $this;
    }
    public function jinit_StaticPagesDbInitInfo_0() {
        $this->jinit_DbInitInfo_2(self::$INITFILE, true);
        $this->initFields_StaticPagesDbInitInfo();
        return $this;
    }
    public function jinit_StaticPagesDbInitInfo_1($read) {
        $this->jinit_DbInitInfo_2(self::$INITFILE, $read);
        $this->initFields_StaticPagesDbInitInfo();
        return $this;
    }
}

\org\allbinary\business\init\db\StaticPagesDbInitInfo::jclinit();

