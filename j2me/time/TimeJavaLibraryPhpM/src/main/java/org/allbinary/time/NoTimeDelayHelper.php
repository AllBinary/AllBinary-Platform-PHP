<?php
// Generated Code Do Not Modify
namespace org\allbinary\time;

class NoTimeDelayHelper extends \org\allbinary\time\TimeDelayHelper {
    public static $jci_NoTimeDelayHelper = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_NoTimeDelayHelper) {
            return;
        }
        self::$jci_NoTimeDelayHelper = true;
        self::$SINGLETON = (new \org\allbinary\time\NoTimeDelayHelper())->jinit_NoTimeDelayHelper_0();
    }

    public function initFields_NoTimeDelayHelper() {
        return $this;
    }
    public function jinit_NoTimeDelayHelper_0() {
        $this->jinit_TimeDelayHelper_1(0);
        $this->initFields_NoTimeDelayHelper();
        return $this;
    }
    public function isTimeTNT_0() {
        return true;
    }
    public function isTimeSinceTNT_1($delay) {
        return true;
    }
    public function isTime_1($currentTime) {
        return true;
    }
    public function isTimeSince_2($delay, $currentTime) {
        return true;
    }
}

\org\allbinary\time\NoTimeDelayHelper::jclinit();

