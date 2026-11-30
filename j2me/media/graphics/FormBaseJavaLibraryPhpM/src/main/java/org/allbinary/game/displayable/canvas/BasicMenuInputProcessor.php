<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class BasicMenuInputProcessor extends \org\allbinary\game\input\PlayerGameInput implements \org\allbinary\input\motion\gesture\observer\BaseMotionGestureEventListener {
    public $motionGestureEventList = null;
    public $canvas = null;
    public static $jci_BasicMenuInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_BasicMenuInputProcessor) {
            return;
        }
        self::$jci_BasicMenuInputProcessor = true;
    }

    public function initFields_BasicMenuInputProcessor() {
        $this->motionGestureEventList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->canvas = \javax\microedition\lcdui\NullCanvas::$NULL_CANVAS;
        return $this;
    }
    public function jinit_BasicMenuInputProcessor_3($gameKeyEventList, $playerInputId, $gameCanvas) {
        $this->jinit_PlayerGameInput_3($gameKeyEventList, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0(), $playerInputId);
        $this->initFields_BasicMenuInputProcessor();
        $this->canvas = $gameCanvas;
        return $this;
    }
    public function onMotionGestureEvent_1($motionGestureEvent) {
        $this->motionGestureEventList->add_1($motionGestureEvent);
    }
    public function onScrolledMotionGestureEvent_1($motionGestureEvent) {
    }
    public function setCanvas_1($canvas) {
        $this->canvas = $canvas;
    }
    public function getCanvas_0() {
        return $this->canvas;
    }
    public function processInputList_0() {
        return -1;
    }
}

\org\allbinary\game\displayable\canvas\BasicMenuInputProcessor::jclinit();

