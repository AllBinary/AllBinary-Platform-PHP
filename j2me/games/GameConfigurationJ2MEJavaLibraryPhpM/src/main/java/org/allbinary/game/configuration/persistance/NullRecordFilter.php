<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\persistance;

class NullRecordFilter extends \java\lang\Object_ implements \javax\microedition\rms\RecordFilter {
    public static $jci_NullRecordFilter = false;
    public static $NULL_RECORD_FILTER = null;

    public static function jclinit() {
        if (self::$jci_NullRecordFilter) {
            return;
        }
        self::$jci_NullRecordFilter = true;
        self::$NULL_RECORD_FILTER = (new \org\allbinary\game\configuration\persistance\NullRecordFilter())->jinit_NullRecordFilter_0();
    }

    public function initFields_NullRecordFilter() {
        return $this;
    }

    public function jinit_NullRecordFilter_0() {
        $this->jinit_Object_0();
        $this->initFields_NullRecordFilter();
        return $this;
    }
    public function matches_1($candidate) {
        return true;
    }
}

\org\allbinary\game\configuration\persistance\NullRecordFilter::jclinit();

