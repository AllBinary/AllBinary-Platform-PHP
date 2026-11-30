<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class BasicPlayer extends \java\lang\Object_ implements \javax\microedition\media\Player, \org\allbinary\media\audio\TimeBaseInterface, \org\allbinary\media\audio\Controllable2 {
    public $listenersList = null;
    public $timeBase = null;
    public $stateP = 0;
    public $loopCountP = 0;
    public static $jci_BasicPlayer = false;
    public static $CONTROL_TYPE = 'ToneControl';

    public static function jclinit() {
        if (self::$jci_BasicPlayer) {
            return;
        }
        self::$jci_BasicPlayer = true;
    }

    public function initFields_BasicPlayer() {
        $this->listenersList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_BasicPlayer_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicPlayer();
        $this->setLoopCount_1(0);
        $this->setState_1(\javax\microedition\media\Player_jstatics::$UNREALIZED);
        return $this;
    }
    public function getContentType_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function getControl_1($controlType) {
        return (new \org\allbinary\media\audio\NullControl())->jinit_NullControl_0();
    }
    public function getControls_0() {
        return \JR::newArray(0, null);
    }
    public function close_0() {
    }
    public function addPlayerListener_1($playerListener) {
        if ((!$this->listenersList->contains_1($playerListener))) {
            $this->listenersList->add_1($playerListener);
        }
    }
    public function removePlayerListener_1($playerListener) {
        $this->listenersList->remove_1($playerListener);
    }
    public function getState_0() {
        return $this->stateP;
    }
    public function setState_1($state) {
        $this->stateP = $state;
    }
    public function getDuration_0() {
        return 0;
    }
    public function getMediaTime_0() {
        return 0;
    }
    public function getTimeBase_0() {
        return $this->timeBase;
    }
    public function setTimeBase_1($timeBase) {
        $this->timeBase = $timeBase;
    }
    public function deallocate_0() {
    }
    public function prefetch_0() {
    }
    public function realize_0() {
    }
    public function setLoopCount_1($count) {
        $this->loopCountP = $count;
    }
    public function getLoopCount_0() {
        return $this->loopCountP;
    }
    public function setMediaTime_1($now) {
        return 0;
    }
    public function start_0() {
        $this->setState_1(\javax\microedition\media\Player_jstatics::$STARTED);
    }
    public function stop_0() {
        $this->setState_1(\javax\microedition\media\Player_jstatics::$PREFETCHED);
    }
    public function setVolume_2($leftVolume, $rightVolume) {
    }
}

\org\allbinary\media\audio\BasicPlayer::jclinit();

