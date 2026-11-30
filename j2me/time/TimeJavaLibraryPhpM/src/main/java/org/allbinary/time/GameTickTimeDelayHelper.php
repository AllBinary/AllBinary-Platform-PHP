<?php
// Generated Code Do Not Modify
namespace org\allbinary\time;

class GameTickTimeDelayHelper extends \java\lang\Object_ {
    public $timeDelta = 0;
    public $startTime = 0;
    public $lastStartTime = 0;
    public static $jci_GameTickTimeDelayHelper = false;

    public static function jclinit() {
        if (self::$jci_GameTickTimeDelayHelper) {
            return;
        }
        self::$jci_GameTickTimeDelayHelper = true;
    }

    public function initFields_GameTickTimeDelayHelper() {
        return $this;
    }
    public function jinit_GameTickTimeDelayHelper_1($startTime) {
        $this->jinit_Object_0();
        $this->initFields_GameTickTimeDelayHelper();
        $this->startTime = $startTime;
        $this->lastStartTime = 0;
        return $this;
    }
    public function setStartTime_0() {
        $this->startTime = \java\lang\System::currentTimeMillis_0();
        return $this->startTime;
    }
    public function loop_0() {
        if (($this->lastStartTime == \java\lang\Long::$MIN_VALUE)) {
            $this->timeDelta = 0;
        } else {
            $this->timeDelta = \JR::lsub(\java\lang\System::currentTimeMillis_0(), $this->lastStartTime);
        }
    }
    public function getTimeFromStart_0() {
        return \JR::lsub($this->startTime, $this->lastStartTime);
    }
}

\org\allbinary\time\GameTickTimeDelayHelper::jclinit();

