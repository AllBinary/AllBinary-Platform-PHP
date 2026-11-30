<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class CommandFormInputProcessor extends \org\allbinary\game\displayable\canvas\BasicMenuInputProcessor {
    public $MOTION_GESTURE_SOURCE_ID = 0;
    public $CLICK_DELAY = 0;
    public $clickTimeHelper = null;
    public $DOUBLE_CLICK_DELAY = 0;
    public $doubleClickTimeHelper = null;
    public $isSingleKeyProcessing = false;
    public $form = null;
    public $hasPressed = false;
    public $PROCESS_COMMAND = null;
    public $NAME_LABEL = null;
    public static $jci_CommandFormInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_CommandFormInputProcessor) {
            return;
        }
        self::$jci_CommandFormInputProcessor = true;
    }

    public function initFields_CommandFormInputProcessor() {
        $this->MOTION_GESTURE_SOURCE_ID = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0()->MOTION_GESTURE_SOURCE_ID;
        $this->CLICK_DELAY = 150;
        $this->clickTimeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1($this->CLICK_DELAY);
        $this->DOUBLE_CLICK_DELAY = 1200;
        $this->doubleClickTimeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1($this->DOUBLE_CLICK_DELAY);
        $this->isSingleKeyProcessing = \org\allbinary\game\configuration\feature\InputFeatureFactory::getInstance_0()->isSingleKeyProcessing_0();
        $this->hasPressed = false;
        $this->PROCESS_COMMAND = 'processCommand';
        $this->NAME_LABEL = ' ScrollSelectionForm: ';
        return $this;
    }
    public function jinit_CommandFormInputProcessor_4($gameKeyEventList, $playerInputId, $gameCanvas, $form) {
        $this->jinit_BasicMenuInputProcessor_3($gameKeyEventList, $playerInputId, $gameCanvas);
        $this->initFields_CommandFormInputProcessor();
        $this->form = $form;
        return $this;
    }
    public function processInput_1($key) {
        if ((((($key == \javax\microedition\lcdui\Canvas::$LEFT) || ($key == \javax\microedition\lcdui\Canvas::$RIGHT)) || ($key == \javax\microedition\lcdui\Canvas::$UP)) || ($key == \javax\microedition\lcdui\Canvas::$DOWN))) {
            \org\allbinary\media\audio\PrimaryPlayerQueueFactory::getInstance_0()->add_1(\org\allbinary\media\audio\SelectSound::getInstance_0());
            $this->form->processInputKey_1($key);
            return 1;
        } else if (($key == \javax\microedition\lcdui\Canvas::$FIRE)) {
            \org\allbinary\media\audio\PrimaryPlayerQueueFactory::getInstance_0()->add_1(\org\allbinary\media\audio\SelectSound::getInstance_0());
            return $this->processCommand_0();
        }
        return 0;
    }
    public function processCommand_0() {
        $commandCurrentSelectionForm = $this->form;
        $command = $commandCurrentSelectionForm->getSelectedCommand_0();
        $this->logUtil->putF_3($command->toString_0(), $this, $this->PROCESS_COMMAND);
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $openGLFeatureFactory = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0();
        if (((\org\allbinary\game\layer\SWTUtil::$isSWT && $features->isFeature_1($openGLFeatureFactory->OPENGL)) && (!\JR::same($command, \org\allbinary\game\commands\GameCommandsFactory::getInstance_0()->EXIT_COMMAND)))) {
            (new \org\allbinary\game\displayable\canvas\CommandRunnable())->jinit_CommandRunnable_2($this, $command)->run_0();
        } else {
            \org\allbinary\thread\PrimaryThreadPool::getInstance_0()->runTask_1((new \org\allbinary\game\displayable\canvas\CommandRunnable())->jinit_CommandRunnable_2($this, $command));
        }
        if ((\JR::same($command, \org\allbinary\game\commands\GameCommandsFactory::getInstance_0()->QUIT_COMMAND))) {
            return -1;
        } else {
            return 1;
        }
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
                $key = $gameKeyEvent->getKey_0();
                if (($gameKeyEvent->getSourceId_0() != $this->MOTION_GESTURE_SOURCE_ID)) {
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
        } catch (\Throwable $jxN83328) {
            $jcN83328 = \JR::caught($jxN83328);
            if (($jcN83328 instanceof \java\lang\Exception)) {
                $e = $jcN83328;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->gameInputStrings->PROCESS_INPUT, $e);
            return -1;
            } else {
                throw $jxN83328;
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
        $touchMotionGestureFactory = \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0();
        $motionGestureInput = $motionGestureEvent->getMotionGesture_0();
        if ((\JR::same($motionGestureInput, $touchMotionGestureFactory->RELEASED))) {
            $point = $motionGestureEvent->getCurrentPoint_0();
            if ($this->form->isInForm_1($point)) {
                $index = $this->form->getSelectedIndexForPoint_1($point);
                if (($index != -1)) {
                    \org\allbinary\media\audio\PrimaryPlayerQueueFactory::getInstance_0()->add_1(\org\allbinary\media\audio\SelectSound::getInstance_0());
                    if (($index == $this->form->getSelectedIndex_0())) {
                        if ($this->clickTimeHelper->isTimeTNT_0()) {
                            $this->processCommand_0();
                        }
                    } else {
                        $this->form->setSelectedIndex_1($index);
                    }
                } else {
                }
            }
            if ($this->hasPressed) {
                if ((!$this->doubleClickTimeHelper->isTimeTNT_0())) {
                    $this->logUtil->putF_3('Double Press', $this, $this->gameInputStrings->PROCESS_MOTION_INPUT);
                    $this->processCommand_0();
                }
                $this->doubleClickTimeHelper->delay = $this->DOUBLE_CLICK_DELAY;
                $this->doubleClickTimeHelper->setStartTimeTNT_0();
            }
            $this->hasPressed = false;
        } else if ((\JR::same($motionGestureInput, $touchMotionGestureFactory->PRESSED))) {
            $this->doubleClickTimeHelper->delay = 0;
            $this->hasPressed = true;
        }
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(parent::toString_0())->append_1($this->NAME_LABEL)->append_1($this->form->toString_0())->toString_0();
    }
}

\org\allbinary\game\displayable\canvas\CommandFormInputProcessor::jclinit();

