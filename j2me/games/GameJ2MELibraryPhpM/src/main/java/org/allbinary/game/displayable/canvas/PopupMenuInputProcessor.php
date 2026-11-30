<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class PopupMenuInputProcessor extends \org\allbinary\game\displayable\canvas\BasicMenuInputProcessor {
    public $rectangleCollisionUtil = null;
    public $CLICK_DELAY = 0;
    public $clickTimeHelper = null;
    public $rectangle = null;
    public static $jci_PopupMenuInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_PopupMenuInputProcessor) {
            return;
        }
        self::$jci_PopupMenuInputProcessor = true;
    }

    public function initFields_PopupMenuInputProcessor() {
        $this->rectangleCollisionUtil = \org\allbinary\math\RectangleCollisionUtil::getInstance_0();
        $this->CLICK_DELAY = 120;
        $this->clickTimeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1($this->CLICK_DELAY);
        return $this;
    }
    public function jinit_PopupMenuInputProcessor_4($gameKeyEventList, $playerInputId, $gameCanvas, $rectangle) {
        $this->jinit_BasicMenuInputProcessor_3($gameKeyEventList, $playerInputId, $gameCanvas);
        $this->initFields_PopupMenuInputProcessor();
        $this->rectangle = $rectangle;
        return $this;
    }
    public function init_1($rectangle) {
        $this->rectangle = $rectangle;
    }
    public function processInput_1($key) {
        if (($key == \javax\microedition\lcdui\Canvas::$KEY_STAR)) {
            $gameCanvas = $this->getCanvas_0();
            $gameCanvas->toggleMenu_0();
            return 1;
        }
        return 0;
    }
    public function processInputList_0() {
        try {
            $motionInputsIndex = $this->processMotionInputs_0();
            $list = $this->getGameKeyEventList_0();
            $size = $list->size_0();
            $key = 0;
            $gameKeyEvent = null;
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $gameKeyEvent = $list->objectArray[$index];
                if (($gameKeyEvent !== null)) {
                    $key = $gameKeyEvent->getKey_0();
                    if (($this->processInput_1($key) == 1)) {
                        break;
                    }
                }
            }
            $this->clear_0();
            if ((($size > 0) || ($motionInputsIndex >= 0))) {
                return 1;
            } else {
                return -1;
            }
        } catch (\Throwable $jxN82629) {
            $jcN82629 = \JR::caught($jxN82629);
            if (($jcN82629 instanceof \java\lang\Exception)) {
                $e = $jcN82629;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\game\input\GameInputStrings::getInstance_0()->PROCESS_INPUT, $e);
            return -1;
            } else {
                throw $jxN82629;
            }
        }
    }
    public function processMotionInputs_0() {
        $lastIndex = \JR::i32($this->motionGestureEventList->size_0() - 1);
        if (($lastIndex >= 0)) {
            $motionGestureEvent = $this->motionGestureEventList->objectArray[$lastIndex];
            $this->processMotionInput_1($motionGestureEvent);
        }
        $this->motionGestureEventList->clear_0();
        return $lastIndex;
    }
    public function processMotionInput_1($motionGestureEvent) {
        if (($motionGestureEvent === null)) {
            $this->logUtil->putF_3('Exception: Bug', $this, $this->gameInputStrings->PROCESS_MOTION_INPUT);
            return;
        }
        $touchMotionGestureFactory = \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0();
        $motionGestureInput = $motionGestureEvent->getMotionGesture_0();
        if ((\JR::same($motionGestureInput, $touchMotionGestureFactory->RELEASED))) {
            $point = $motionGestureEvent->getCurrentPoint_0();
            $rectPoint = $this->rectangle->getPoint_0();
            if ($this->rectangleCollisionUtil->isInside_6($rectPoint->getX_0(), $rectPoint->getY_0(), \JR::i32($this->rectangle->getMaxX_0() + 20), $this->rectangle->getMaxY_0(), $point->getX_0(), $point->getY_0())) {
                if ($this->clickTimeHelper->isTimeTNT_0()) {
                    $gameCanvas = $this->getCanvas_0();
                    $gameCanvas->toggleMenu_0();
                }
            }
        }
    }
}

\org\allbinary\game\displayable\canvas\PopupMenuInputProcessor::jclinit();

