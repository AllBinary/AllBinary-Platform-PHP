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
        } catch (\Throwable $jxN80684) {
            $jcN80684 = \JR::caught($jxN80684);
            if (($jcN80684 instanceof \java\lang\Exception)) {
                $e = $jcN80684;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->gameInputStrings->ON_PRESS_GAME_KEY, $e);
            } else {
                throw $jxN80684;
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
        } catch (\Throwable $jxN80982) {
            $jcN80982 = \JR::caught($jxN80982);
            if (($jcN80982 instanceof \java\lang\Exception)) {
                $e = $jcN80982;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->gameInputStrings->ON_DOWN_GAME_KEY, $e);
            } else {
                throw $jxN80982;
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
        } catch (\Throwable $jxN81280) {
            $jcN81280 = \JR::caught($jxN81280);
            if (($jcN81280 instanceof \java\lang\Exception)) {
                $e = $jcN81280;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->gameInputStrings->ON_UP_GAME_KEY, $e);
            } else {
                throw $jxN81280;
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
        } catch (\Throwable $jxN81578) {
            $jcN81578 = \JR::caught($jxN81578);
            if (($jcN81578 instanceof \java\lang\Exception)) {
                $e = $jcN81578;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'onMotionGestureEvent', $e);
            } else {
                throw $jxN81578;
            }
        }
    }
}

\org\allbinary\game\displayable\canvas\ImmediateCommandFormInputProcessor::jclinit();

