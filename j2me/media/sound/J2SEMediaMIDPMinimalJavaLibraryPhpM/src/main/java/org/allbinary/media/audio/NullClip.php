<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class NullClip extends \java\lang\Object_ implements \javax\sound\sampled\Clip {
    public static $jci_NullClip = false;
    public static $NULL_CONTROL = null;

    public static function jclinit() {
        if (self::$jci_NullClip) {
            return;
        }
        self::$jci_NullClip = true;
        self::$NULL_CONTROL = (new \org\allbinary\media\audio\NullJ2SEControl())->jinit_NullJ2SEControl_1(\javax\sound\sampled\BooleanControl::$Type->MUTE);
    }

    public function initFields_NullClip() {
        return $this;
    }

    public function jinit_NullClip_0() {
        $this->jinit_Object_0();
        $this->initFields_NullClip();
        return $this;
    }
    public function open_4($format, $data, $offset, $bufferSize) {
    }
    public function open_1($stream) {
    }
    public function getFrameLength_0() {
        return 0;
    }
    public function getMicrosecondLength_0() {
        return 0;
    }
    public function setFramePosition_1($frames) {
    }
    public function setMicrosecondPosition_1($microseconds) {
    }
    public function setLoopPoints_2($start, $end) {
    }
    public function loop_1($count) {
    }
    public function drain_0() {
    }
    public function flush_0() {
    }
    public function start_0() {
    }
    public function stop_0() {
    }
    public function isRunning_0() {
        return false;
    }
    public function isActive_0() {
        return false;
    }
    public function getFormat_0() {
        return \org\allbinary\media\audio\NullAudioFormat::$NULL_AUDIO_FORMAT;
    }
    public function getBufferSize_0() {
        return 0;
    }
    public function available_0() {
        return 0;
    }
    public function getFramePosition_0() {
        return 0;
    }
    public function getLongFramePosition_0() {
        return 0;
    }
    public function getMicrosecondPosition_0() {
        return 0;
    }
    public function getLevel_0() {
        return \JR::f32(0.0);
    }
    public function getLineInfo_0() {
        return (new \javax\sound\sampled\DataLine_Info())->jinit_Info_2(\JR::getClass($this), \org\allbinary\media\audio\NullAudioFormat::$NULL_AUDIO_FORMAT);
    }
    public function open_0() {
    }
    public function close_0() {
    }
    public function isOpen_0() {
        return false;
    }
    public function getControls_0() {
        return \JR::newArray(0, null);
    }
    public function isControlSupported_1($control) {
        return false;
    }
    public function getControl_1($control) {
        return self::$NULL_CONTROL;
    }
    public function addLineListener_1($listener) {
    }
    public function removeLineListener_1($listener) {
    }
}

\org\allbinary\media\audio\NullClip::jclinit();

