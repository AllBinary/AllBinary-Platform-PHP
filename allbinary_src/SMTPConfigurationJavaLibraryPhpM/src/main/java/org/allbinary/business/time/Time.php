<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\time;

class Time extends \java\lang\Object_ {
    public $timeLong = null;
    public static $jci_Time = false;

    public static function jclinit() {
        if (self::$jci_Time) {
            return;
        }
        self::$jci_Time = true;
    }

    public function initFields_Time() {
        return $this;
    }
    public function jinit_Time_1_String($time) {
        $this->jinit_Object_0();
        $this->initFields_Time();
        $this->timeLong = \JR::box('Long', $time);
        return $this;
    }
    public function jinit_Time_1_long($time) {
        $this->jinit_Object_0();
        $this->initFields_Time();
        $this->timeLong = \JR::box('Long', $time);
        return $this;
    }
    public function getLong_0() {
        return $this->timeLong;
    }
    public function getlong_0() {
        return \JN::longValue_0($this->timeLong);
    }
    public function toString_0() {
        return \JN::toString_0($this->getLong_0());
    }
    public function jinit_Time_1($a1) {
        if (\JR::isInt($a1)) {
            return $this->jinit_Time_1_long($a1);
        }
        if (\JR::isStr($a1)) {
            return $this->jinit_Time_1_String($a1);
        }
        return $this->jinit_Time_1_long($a1);
    }
}

\org\allbinary\business\time\Time::jclinit();

