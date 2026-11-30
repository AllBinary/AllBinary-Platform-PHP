<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\entry;

class EntryData extends \java\lang\Object_ {
    public $ID = null;
    public $ENCRYPTION = null;
    public $TIMECREATED = null;
    public $LASTMODIFIED = null;
    public $DEFAULT = null;
    public $SPECIAL = null;
    public $ENABLE = null;
    public $YES = null;
    public $NO = null;
    public static $jci_EntryData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_EntryData) {
            return;
        }
        self::$jci_EntryData = true;
        self::$instance = (new \org\allbinary\business\entry\EntryData())->jinit_EntryData_0();
    }

    public function initFields_EntryData() {
        $this->ID = 'ENTRY_ID';
        $this->ENCRYPTION = 'ENTRY_ENCRYPTION';
        $this->TIMECREATED = 'ENTRY_TIMECREATED';
        $this->LASTMODIFIED = 'ENTRY_LASTMODIFIED';
        $this->DEFAULT = 'ENTRY_DEFAULT';
        $this->SPECIAL = 'ENTRY_SPECIAL';
        $this->ENABLE = 'ENTRY_ENABLE';
        $this->YES = 'Yes';
        $this->NO = 'No';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_EntryData_0() {
        $this->jinit_Object_0();
        $this->initFields_EntryData();
        return $this;
    }
}

\org\allbinary\business\entry\EntryData::jclinit();

