<?php
// Generated Code Do Not Modify
namespace org\allbinary\time;

class TimeDelayHelper extends \java\lang\Object_ {
    public $startTime = 0;
    public $elapsedTimeAtPause = 0;
    public $delay = 0;
    public static $jci_TimeDelayHelper = false;

    public static function jclinit() {
        if (self::$jci_TimeDelayHelper) {
            return;
        }
        self::$jci_TimeDelayHelper = true;
    }

    public function initFields_TimeDelayHelper() {
        $this->startTime = -1;
        $this->elapsedTimeAtPause = \java\lang\Long::$MIN_VALUE;
        return $this;
    }
    public function jinit_TimeDelayHelper_1($delay) {
        $this->jinit_Object_0();
        $this->initFields_TimeDelayHelper();
        $this->delay = $delay;
        $this->setStartTimeTNT_0();
        return $this;
    }
    public function isTimeTNT_0() {
        $currentTime = \java\lang\System::currentTimeMillis_0();
        if ((\JR::lsub($currentTime, $this->startTime) > $this->delay)) {
            $this->startTime = $currentTime;
            return true;
        }
        return false;
    }
    public function isTimeSinceTNT_1($delay) {
        $currentTime = \java\lang\System::currentTimeMillis_0();
        if ((\JR::lsub($currentTime, $this->startTime) > $delay)) {
            $this->startTime = $currentTime;
            return true;
        }
        return false;
    }
    public function isTime_1($currentTime) {
        if ((\JR::lsub($currentTime, $this->startTime) > $this->delay)) {
            $this->startTime = $currentTime;
            return true;
        }
        return false;
    }
    public function isTimeWithoutReset_1($currentTime) {
        if ((\JR::lsub($currentTime, $this->startTime) > $this->delay)) {
            return true;
        }
        return false;
    }
    public function isTimeSince_2($delay, $currentTime) {
        if ((\JR::lsub($currentTime, $this->startTime) > $this->delay)) {
            $this->startTime = $currentTime;
            return true;
        }
        return false;
    }
    public function getElapsedTNT_0() {
        return \JR::lsub(\java\lang\System::currentTimeMillis_0(), $this->startTime);
    }
    public function getElapsed_1($currentTime) {
        return \JR::lsub($currentTime, $this->startTime);
    }
    public function isElapsed_2($currentTime, $time) {
        if (($this->getElapsed_1($currentTime) > $time)) {
            return true;
        } else {
            return false;
        }
    }
    public function isElapsedTNT_1($time) {
        if (($this->getElapsedTNT_0() > $time)) {
            return true;
        } else {
            return false;
        }
    }
    public function setStartTime_1($startTime) {
        $this->startTime = $startTime;
    }
    public function getStartTime_0() {
        return $this->startTime;
    }
    public function setStartTimeTNT_0() {
        $this->startTime = \java\lang\System::currentTimeMillis_0();
    }
    public function pause_0() {
        $this->elapsedTimeAtPause = $this->getElapsedTNT_0();
        $this->startTime = \java\lang\Long::$MAX_VALUE;
    }
    public function resume_0() {
        if (($this->elapsedTimeAtPause != \java\lang\Long::$MIN_VALUE)) {
            $this->startTime = \JR::ladd(\java\lang\System::currentTimeMillis_0(), $this->elapsedTimeAtPause);
            $this->elapsedTimeAtPause = \java\lang\Long::$MIN_VALUE;
            $this->setStartTimeTNT_0();
            return true;
        }
        return false;
    }
    public function toStringAt_1($currentTime) {
        $elapsed = $this->getElapsed_1($currentTime);
        if (($elapsed > 0)) {
            $commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
            $elapsedAsString = \java\lang\Long::toString_1($elapsed);
            return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($commonLabels->START)->appendlong_1($this->startTime)->append_1($commonLabels->CURRENT)->appendlong_1($currentTime)->append_1($commonLabels->ELAPSED)->append_1($elapsedAsString)->toString_0();
        } else {
            return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        }
    }
    public function toString_0() {
        $currentTime = \java\lang\System::currentTimeMillis_0();
        $elapsed = $this->getElapsed_1($currentTime);
        if (($elapsed > 0)) {
            $commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
            $elapsedAsString = \java\lang\Long::toString_1($elapsed);
            return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($commonLabels->START)->appendlong_1($this->startTime)->append_1($commonLabels->CURRENT)->appendlong_1($currentTime)->append_1($commonLabels->ELAPSED)->append_1($elapsedAsString)->toString_0();
        } else {
            return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        }
    }
}

\org\allbinary\time\TimeDelayHelper::jclinit();

