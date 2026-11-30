<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\time\modified;

class TimeLastModified extends \org\allbinary\business\time\Time {
    public static $jci_TimeLastModified = false;

    public static function jclinit() {
        if (self::$jci_TimeLastModified) {
            return;
        }
        self::$jci_TimeLastModified = true;
    }

    public function initFields_TimeLastModified() {
        return $this;
    }
    public function jinit_TimeLastModified_1_String($time) {
        $this->jinit_Time_1(\java\lang\Long::parseLong_1($time));
        $this->initFields_TimeLastModified();
        return $this;
    }
    public function jinit_TimeLastModified_1_long($time) {
        $this->jinit_Time_1($time);
        $this->initFields_TimeLastModified();
        return $this;
    }
    public function jinit_TimeLastModified_1($a1) {
        if (\JR::isInt($a1)) {
            return $this->jinit_TimeLastModified_1_long($a1);
        }
        if (\JR::isStr($a1)) {
            return $this->jinit_TimeLastModified_1_String($a1);
        }
        return $this->jinit_TimeLastModified_1_long($a1);
    }
}

\org\allbinary\business\time\modified\TimeLastModified::jclinit();

