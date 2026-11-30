<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\hud;

class LapInfo extends \java\lang\Object_ {
    public $numberOfLaps = 0;
    public $totalLaps = 0;
    public static $jci_LapInfo = false;
    public static $NULL_LAP_INFO = null;

    public static function jclinit() {
        if (self::$jci_LapInfo) {
            return;
        }
        self::$jci_LapInfo = true;
        self::$NULL_LAP_INFO = (new \org\allbinary\game\layer\hud\LapInfo())->jinit_LapInfo_1(-1);
    }

    public function initFields_LapInfo() {
        return $this;
    }
    public function jinit_LapInfo_1($totalLaps) {
        $this->jinit_Object_0();
        $this->initFields_LapInfo();
        $this->totalLaps = $totalLaps;
        $this->numberOfLaps = 1;
        return $this;
    }
    public function add_0() {
        $this->numberOfLaps = \JR::i32($this->numberOfLaps + 1);
    }
    public function getCurrentLap_0() {
        return $this->numberOfLaps;
    }
    public function getTotalLaps_0() {
        return $this->totalLaps;
    }
    public function isDone_0() {
        if (($this->numberOfLaps >= $this->totalLaps)) {
            return true;
        }
        return false;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('isDone: ');
        $stringBuffer->appendboolean_1($this->isDone_0());
        $stringBuffer->append_1(' CurrentLap: ');
        $stringBuffer->appendint_1($this->getCurrentLap_0());
        $stringBuffer->append_1(' Total Laps: ');
        $stringBuffer->appendint_1($this->getTotalLaps_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\layer\hud\LapInfo::jclinit();

