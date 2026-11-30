<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion\api5;

class GameInputMotionEventProcessorAPI5 extends \org\allbinary\android\input\motion\BaseGameInputMotionEventProcessor {
    public $logUtil = null;
    public $displayInfo = null;
    public $motionRecognizerArray = null;
    public $TOTAL_MINUS_ONE = 0;
    public static $jci_GameInputMotionEventProcessorAPI5 = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameInputMotionEventProcessorAPI5) {
            return;
        }
        self::$jci_GameInputMotionEventProcessorAPI5 = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_GameInputMotionEventProcessorAPI5() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\android\input\motion\api5\GameInputMotionEventProcessorAPI5())->jinit_GameInputMotionEventProcessorAPI5_0();
        }
        return self::$instance;
    }
    public function jinit_GameInputMotionEventProcessorAPI5_0() {
        $this->jinit_BaseGameInputMotionEventProcessor_0();
        $this->initFields_GameInputMotionEventProcessorAPI5();
        $size = \org\allbinary\android\input\motion\api5\GameInputMotionInfoAPI5::getInstance_0()->MAX_POINTERS;
        $this->motionRecognizerArray = \JR::newArray($size, null);
        $this->TOTAL_MINUS_ONE = $size;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->motionRecognizerArray[$index] = (new \org\allbinary\input\motion\AllMotionRecognizer())->jinit_AllMotionRecognizer_0();
        }
        return $this;
    }
    public function isValid_1($pointerId) {
        if (($pointerId > $this->TOTAL_MINUS_ONE)) {
            $message = 'Log that the pointer Ids are not what would be expected or Android has more than what I set my stuff to support pointerId: ';
            \org\allbinary\logic\communication\log\ForcedLogUtil::log_2((\JR::s($message) . ($pointerId)), $this);
            return false;
        } else {
            return true;
        }
    }
    public function process_1($motionEvent) {
        try {
            $action = $motionEvent->getAction_0();
            $total = \count($this->motionRecognizerArray);
            if (($total > $motionEvent->getPointerCount_0())) {
                $total = $motionEvent->getPointerCount_0();
            } else {
                $message = 'Log that Android has more pointers than I have expected so increase it motionEvent.getPointerCount(): ';
                \org\allbinary\logic\communication\log\ForcedLogUtil::log_2((\JR::s($message) . \JR::str($motionEvent->getPointerCount_0())), $this);
            }
            $totalMinusOne = \JR::i32($total - 1);
            if (($action == \android\view\MotionEvent::$ACTION_DOWN)) {
                $pointerIndex = $totalMinusOne;
                for (; ($pointerIndex >= 0); $pointerIndex = \JR::i32($pointerIndex - 1)) {
                    $pointerId = $motionEvent->getPointerId_1($pointerIndex);
                    if ($this->isValid_1($pointerId)) {
                        $scalableListener = $this->displayInfo->getScalableListener_0();
                        $x = \JR::d2i((\JR::ddiv((\JR::arith('MINUS', $motionEvent->getX_1($pointerIndex), $this->displayInfo->getLeft_0())), $scalableListener->getRatio_1($this->displayInfo->getRatio_0()))));
                        $y = \JR::d2i((\JR::ddiv((\JR::arith('MINUS', $motionEvent->getY_1($pointerIndex), $this->displayInfo->getTop_0())), $scalableListener->getRatio_1($this->displayInfo->getRatio_0()))));
                        $this->motionRecognizerArray[$pointerId]->processStartMotionEvent_4($x, $y, $motionEvent->getDeviceId_0(), 0);
                    }
                }
            } else if ((($action == \android\view\MotionEvent::$ACTION_UP) || ($action == \android\view\MotionEvent::$ACTION_CANCEL))) {
                $pointerIndex = $totalMinusOne;
                for (; ($pointerIndex >= 0); $pointerIndex = \JR::i32($pointerIndex - 1)) {
                    $pointerId = $motionEvent->getPointerId_1($pointerIndex);
                    if ($this->isValid_1($pointerId)) {
                        $scalableListener = $this->displayInfo->getScalableListener_0();
                        $x = \JR::d2i((\JR::ddiv((\JR::arith('MINUS', $motionEvent->getX_1($pointerIndex), $this->displayInfo->getLeft_0())), $scalableListener->getRatio_1($this->displayInfo->getRatio_0()))));
                        $y = \JR::d2i((\JR::ddiv((\JR::arith('MINUS', $motionEvent->getY_1($pointerIndex), $this->displayInfo->getTop_0())), $scalableListener->getRatio_1($this->displayInfo->getRatio_0()))));
                        $this->motionRecognizerArray[$pointerId]->processEndMotionEvent_4($x, $y, $motionEvent->getDeviceId_0(), 0);
                    }
                }
            } else if (($action == \android\view\MotionEvent::$ACTION_MOVE)) {
                $pointerIndex = $totalMinusOne;
                for (; ($pointerIndex >= 0); $pointerIndex = \JR::i32($pointerIndex - 1)) {
                    $pointerId = $motionEvent->getPointerId_1($pointerIndex);
                    if ($this->isValid_1($pointerId)) {
                        $scalableListener = $this->displayInfo->getScalableListener_0();
                        $x = \JR::d2i((\JR::ddiv((\JR::arith('MINUS', $motionEvent->getX_1($pointerIndex), $this->displayInfo->getLeft_0())), $scalableListener->getRatio_1($this->displayInfo->getRatio_0()))));
                        $y = \JR::d2i((\JR::ddiv((\JR::arith('MINUS', $motionEvent->getY_1($pointerIndex), $this->displayInfo->getTop_0())), $scalableListener->getRatio_1($this->displayInfo->getRatio_0()))));
                        $this->motionRecognizerArray[$pointerId]->processDraggedMotionEvent_4($x, $y, $motionEvent->getDeviceId_0(), 0);
                    }
                }
            }
        } catch (\Throwable $jxN69962) {
            $jcN69962 = \JR::caught($jxN69962);
            if (($jcN69962 instanceof \java\lang\Exception)) {
                $e = $jcN69962;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
            } else {
                throw $jxN69962;
            }
        }
    }
}

\org\allbinary\android\input\motion\api5\GameInputMotionEventProcessorAPI5::jclinit();

