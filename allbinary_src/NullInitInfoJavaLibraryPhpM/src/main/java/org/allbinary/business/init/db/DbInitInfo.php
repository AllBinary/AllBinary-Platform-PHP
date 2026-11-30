<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init\db;

class DbInitInfo extends \org\allbinary\business\init\db\DbConnectionInfo {
    public static $jci_DbInitInfo = false;

    public static function jclinit() {
        if (self::$jci_DbInitInfo) {
            return;
        }
        self::$jci_DbInitInfo = true;
    }

    public function initFields_DbInitInfo() {
        return $this;
    }
    public function jinit_DbInitInfo_2($initFileName, $read) {
        $this->jinit_DbConnectionInfo_0();
        $this->initFields_DbInitInfo();
        return $this;
    }
    public function getUrl_0() {
        $url = parent::getUrl_0();
        \org\allbinary\logic\communication\log\PreLogUtil::put_3(('Url: ' . \JR::s($url)), $this, 'getUrl');
        return $url;
    }
    public function write_0() {
    }
    public function load_0() {
    }
    public function setHasRead_1($value) {
    }
}

\org\allbinary\business\init\db\DbInitInfo::jclinit();

