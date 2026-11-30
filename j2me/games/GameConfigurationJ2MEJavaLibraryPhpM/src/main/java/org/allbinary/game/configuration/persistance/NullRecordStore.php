<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\persistance;

class NullRecordStore extends \javax\microedition\rms\RecordStore {
    public static $jci_NullRecordStore = false;
    public static $NULL_RECORD_STORE = null;

    public static function jclinit() {
        if (self::$jci_NullRecordStore) {
            return;
        }
        self::$jci_NullRecordStore = true;
        self::$NULL_RECORD_STORE = (new \org\allbinary\game\configuration\persistance\NullRecordStore())->jinit_NullRecordStore_0();
    }

    public function initFields_NullRecordStore() {
        return $this;
    }

    public function jinit_NullRecordStore_0() {
        $this->jinit_RecordStore_0();
        $this->initFields_NullRecordStore();
        return $this;
    }
}

\org\allbinary\game\configuration\persistance\NullRecordStore::jclinit();

