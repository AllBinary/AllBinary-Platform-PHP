<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\persistance;

class NullRecordComparator extends \java\lang\Object_ implements \javax\microedition\rms\RecordComparator {
    public static $jci_NullRecordComparator = false;
    public static $NULL_RECORD_COMPARATOR = null;

    public static function jclinit() {
        if (self::$jci_NullRecordComparator) {
            return;
        }
        self::$jci_NullRecordComparator = true;
        self::$NULL_RECORD_COMPARATOR = (new \org\allbinary\game\configuration\persistance\NullRecordComparator())->jinit_NullRecordComparator_0();
    }

    public function initFields_NullRecordComparator() {
        return $this;
    }

    public function jinit_NullRecordComparator_0() {
        $this->jinit_Object_0();
        $this->initFields_NullRecordComparator();
        return $this;
    }
    public function compare_2($rec1, $rec2) {
        return 0;
    }
}

\org\allbinary\game\configuration\persistance\NullRecordComparator::jclinit();

