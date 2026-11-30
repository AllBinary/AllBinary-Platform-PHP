<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class ImmediateCommandFormInputProcessor extends \org\allbinary\game\displayable\canvas\CommandFormInputProcessor {
    public $timeHelper = null;
    public $gameCommandCanvas = null;
    public static $jci_ImmediateCommandFormInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_ImmediateCommandFormInputProcessor) {
            return;
        }
        self::$jci_ImmediateCommandFormInputProcessor = true;
    }

    public function initFields_ImmediateCommandFormInputProcessor() {
        $this->timeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(25);
        return $this;
    }
    public function jinit_ImmediateCommandFormInputProcessor_4($gameKeyEventList, $playerInputId, $gameCommandCanvas, $form) {
        $this->jinit_CommandFormInputProcessor_4($gameKeyEventList, $playerInputId, $gameCommandCanvas, $form);
        $this->initFields_ImmediateCommandFormInputProcessor();
        $this->gameCommandCanvas = $gameCommandCanvas;
        return $this;
    }
    public function onPressGameKeyEvent_1($gameKeyEvent) {
        try {
            parent::onPressGameKeyEvent_1($gameKeyEvent);
            if ($this->timeHelper->isTimeTNT_0()) {
                $this->processInputList_0();
                $this->gameCommandCanvas->repaintBehavior->onChangeRepaint_1($this->getCanvas_0());
            }
        } catch (\Throwable $jxN80467) {
            $jcN80467 = \JR::caught($jxN80467);
            if (($jcN80467 instanceof \java\lang\Exception)) {
                $e = $jcN80467;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->gameInputStrings->ON_PRESS_GAME_KEY, $e);
            } else {
                throw $jxN80467;
            }
        }
    }
    public function onDownGameKeyEvent_1($gameKeyEvent) {
        try {
            parent::onDownGameKeyEvent_1($gameKeyEvent);
            if ($this->timeHelper->isTimeTNT_0()) {
                $this->processInputList_0();
                $this->gameCommandCanvas->repaintBehavior->onChangeRepaint_1($this->getCanvas_0());
            }
        } catch (\Throwable $jxN80765) {
            $jcN80765 = \JR::caught($jxN80765);
            if (($jcN80765 instanceof \java\lang\Exception)) {
                $e = $jcN80765;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->gameInputStrings->ON_DOWN_GAME_KEY, $e);
            } else {
                throw $jxN80765;
            }
        }
    }
    public function onUpGameKeyEvent_1($gameKeyEvent) {
        try {
            parent::onUpGameKeyEvent_1($gameKeyEvent);
            if ($this->timeHelper->isTimeTNT_0()) {
                $this->processInputList_0();
                $this->gameCommandCanvas->repaintBehavior->onChangeRepaint_1($this->getCanvas_0());
            }
        } catch (\Throwable $jxN81063) {
            $jcN81063 = \JR::caught($jxN81063);
            if (($jcN81063 instanceof \java\lang\Exception)) {
                $e = $jcN81063;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->gameInputStrings->ON_UP_GAME_KEY, $e);
            } else {
                throw $jxN81063;
            }
        }
    }
    public function onMotionGestureEvent_1($motionGestureEvent) {
        try {
            parent::onMotionGestureEvent_1($motionGestureEvent);
            if ($this->timeHelper->isTimeTNT_0()) {
                $this->processInputList_0();
                $this->gameCommandCanvas->repaintBehavior->onChangeRepaint_1($this->getCanvas_0());
            }
        } catch (\Throwable $jxN81361) {
            $jcN81361 = \JR::caught($jxN81361);
            if (($jcN81361 instanceof \java\lang\Exception)) {
                $e = $jcN81361;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'onMotionGestureEvent', $e);
            } else {
                throw $jxN81361;
            }
        }
    }
}

\org\allbinary\game\displayable\canvas\ImmediateCommandFormInputProcessor::jclinit();

