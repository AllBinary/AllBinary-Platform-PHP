<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init\db;

class InventoryDbInitInfo extends \org\allbinary\business\init\db\DbInitInfo {
    public static $jci_InventoryDbInitInfo = false;
    public static $INITFILE = 'inventorydbinitdata.dat';

    public static function jclinit() {
        if (self::$jci_InventoryDbInitInfo) {
            return;
        }
        self::$jci_InventoryDbInitInfo = true;
    }

    public function initFields_InventoryDbInitInfo() {
        return $this;
    }
    public function jinit_InventoryDbInitInfo_0() {
        $this->jinit_DbInitInfo_2(self::$INITFILE, true);
        $this->initFields_InventoryDbInitInfo();
        return $this;
    }
    public function jinit_InventoryDbInitInfo_1($read) {
        $this->jinit_DbInitInfo_2(self::$INITFILE, $read);
        $this->initFields_InventoryDbInitInfo();
        return $this;
    }
}

\org\allbinary\business\init\db\InventoryDbInitInfo::jclinit();

