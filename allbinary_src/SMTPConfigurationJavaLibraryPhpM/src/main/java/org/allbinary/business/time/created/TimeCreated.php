<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\time\created;

class TimeCreated extends \org\allbinary\business\time\Time {
    public static $jci_TimeCreated = false;

    public static function jclinit() {
        if (self::$jci_TimeCreated) {
            return;
        }
        self::$jci_TimeCreated = true;
    }

    public function initFields_TimeCreated() {
        return $this;
    }
    public function jinit_TimeCreated_1_String($time) {
        $this->jinit_Time_1(\java\lang\Long::parseLong_1($time));
        $this->initFields_TimeCreated();
        return $this;
    }
    public function jinit_TimeCreated_1_long($time) {
        $this->jinit_Time_1($time);
        $this->initFields_TimeCreated();
        return $this;
    }
    public function jinit_TimeCreated_1($a1) {
        if (\JR::isInt($a1)) {
            return $this->jinit_TimeCreated_1_long($a1);
        }
        if (\JR::isStr($a1)) {
            return $this->jinit_TimeCreated_1_String($a1);
        }
        return $this->jinit_TimeCreated_1_long($a1);
    }
}

\org\allbinary\business\time\created\TimeCreated::jclinit();

