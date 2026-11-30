<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java\number;

class LongData extends \java\lang\Object_ {
    public static $jci_LongData = false;
    public static $MAX_LONG_LENGTH = 0;

    public static function jclinit() {
        if (self::$jci_LongData) {
            return;
        }
        self::$jci_LongData = true;
        self::$MAX_LONG_LENGTH = \JS::length_0(\JN::toString_0(\JR::box('Long', \java\lang\Long::$MAX_VALUE)));
    }

    public function initFields_LongData() {
        return $this;
    }
    public function jinit_LongData_0() {
        $this->jinit_Object_0();
        $this->initFields_LongData();
        return $this;
    }
}

\org\allbinary\logic\java\number\LongData::jclinit();

