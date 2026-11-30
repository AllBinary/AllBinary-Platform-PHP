<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonsPaintableComposite extends \org\allbinary\graphics\paint\ProcessPaintable implements \org\allbinary\game\input\CompleteMotionGestureInputEventListenerInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $inputMappingInterface = null;
    public $touchButtonsPaintable = null;
    public $timeHelper = null;
    public $released = false;
    public $METHOD_NAME = null;
    public $RELEASE = null;
    public $FAST_REPEAT = null;
    public $IGNORE = null;
    public static $jci_TouchButtonsPaintableComposite = false;

    public static function jclinit() {
        if (self::$jci_TouchButtonsPaintableComposite) {
            return;
        }
        self::$jci_TouchButtonsPaintableComposite = true;
    }

    public function initFields_TouchButtonsPaintableComposite() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->timeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(250);
        $this->released = true;
        $this->METHOD_NAME = 'onCompleteMotionGestureInputEvent';
        $this->RELEASE = 'Ignoring: MotionGestureInput Release';
        $this->FAST_REPEAT = 'Ignoring: MotionGestureInput Repeated To Quickly';
        $this->IGNORE = 'Ignoring: Until Released';
        return $this;
    }
    public function jinit_TouchButtonsPaintableComposite_2($inputMappingInterface, $basicColor) {
        $this->jinit_ProcessPaintable_0();
        $this->initFields_TouchButtonsPaintableComposite();
        $this->inputMappingInterface = $inputMappingInterface;
        \org\allbinary\game\input\CompleteMotionGestureInputEventHandler::getInstance_0()->addListenerInterface_1($this);
        $this->touchButtonsPaintable = (new \org\allbinary\input\motion\button\TouchButtonsMappingPaintable())->jinit_TouchButtonsMappingPaintable_1($basicColor);
        return $this;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onCompleteMotionGestureInputEvent_1($completeMotionGestureInputEvent) {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'onCompleteMotionGestureInputEvent');
            $touchMotionGestureFactory = \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0();
            $gameKeyCompleteMotionGestureInputEvent = $completeMotionGestureInputEvent;
            $gameKey = $gameKeyCompleteMotionGestureInputEvent->getGameKey_0();
            $motionGestureInput = $completeMotionGestureInputEvent->getMotionGestureInput_0();
            if ((\JR::same($motionGestureInput, $touchMotionGestureFactory->RELEASED))) {
                $this->logUtil->putF_3($this->RELEASE, $this, $this->METHOD_NAME);
                $this->released = true;
                return;
            }
            if (((\JR::same($motionGestureInput, \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->NO_MOTION)) && (!$this->timeHelper->isTimeTNT_0()))) {
                $this->logUtil->putF_3($this->FAST_REPEAT, $this, $this->METHOD_NAME);
                return;
            }
            if ((!$this->released)) {
                $this->logUtil->putF_3($this->IGNORE, $this, $this->METHOD_NAME);
                return;
            }
            $this->released = false;
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('GameKey: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($gameKey))->append_1(' MotionGestureInput: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($motionGestureInput))->toString_0(), $this, $this->METHOD_NAME);
            $this->inputMappingInterface->processInputMapping_2($gameKey, $motionGestureInput);
        } catch (\Throwable $jxN70176) {
            $jcN70176 = \JR::caught($jxN70176);
            if (($jcN70176 instanceof \java\lang\Exception)) {
                $e = $jcN70176;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->METHOD_NAME, $e);
            } else {
                throw $jxN70176;
            }
        }
    }
    public function process_0() {
        \org\allbinary\game\input\CompleteMotionGestureInputEventHandler::getInstance_0()->removeListener_1($this);
    }
}

\org\allbinary\input\motion\button\TouchButtonsPaintableComposite::jclinit();

