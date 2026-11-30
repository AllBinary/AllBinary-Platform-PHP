<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture\observer;

class ReleaseControlledMotionGestureListener extends \java\lang\Object_ implements \org\allbinary\input\motion\gesture\observer\MotionGestureEventListener {
    public $logUtil = null;
    public $commonStrings = null;
    public $currentMotionGesture = null;
    public $isMouseGestureOccurring = false;
    public $motionGestureCollection = null;
    public $signed = null;
    public static $jci_ReleaseControlledMotionGestureListener = false;

    public static function jclinit() {
        if (self::$jci_ReleaseControlledMotionGestureListener) {
            return;
        }
        self::$jci_ReleaseControlledMotionGestureListener = true;
    }

    public function initFields_ReleaseControlledMotionGestureListener() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->currentMotionGesture = \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->NO_MOTION;
        $this->isMouseGestureOccurring = false;
        $this->motionGestureCollection = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_ReleaseControlledMotionGestureListener_1($signed) {
        $this->jinit_Object_0();
        $this->initFields_ReleaseControlledMotionGestureListener();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->signed = $signed;
        return $this;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2($this->commonStrings->NOT_IMPLEMENTED, $this);
    }
    public function onUpMotionGestureEvent_1($ev) {
        $this->onMotionGestureEvent_1($ev);
    }
    public function onDownMotionGestureEvent_1($ev) {
        $this->onMotionGestureEvent_1($ev);
    }
    public function onLeftMotionGestureEvent_1($ev) {
        $this->onMotionGestureEvent_1($ev);
    }
    public function onRightMotionGestureEvent_1($ev) {
        $this->onMotionGestureEvent_1($ev);
    }
    public function onDiagonalDownRightMotionGestureEvent_1($ev) {
        $this->onMotionGestureEvent_1($ev);
    }
    public function onDiagonalDownLeftMotionGestureEvent_1($ev) {
        $this->onMotionGestureEvent_1($ev);
    }
    public function onDiagonalUpRightMotionGestureEvent_1($ev) {
        $this->onMotionGestureEvent_1($ev);
    }
    public function onDiagonalUpLeftMotionGestureEvent_1($ev) {
        $this->onMotionGestureEvent_1($ev);
    }
    public function onPressedMotionGestureEvent_1($ev) {
        $this->isMouseGestureOccurring = true;
        $this->currentMotionGesture = \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->NO_MOTION;
        $this->onMotionGestureEvent_1($ev);
    }
    public function onScrolledMotionGestureEvent_1($motionGestureEvent) {
    }
    public function released_1($ev) {
        try {
            if (($this->isMouseGestureOccurring == false)) {
                return;
            }
            $this->isMouseGestureOccurring = false;
            $this->signed->onMotionGestureCompleted_1($this->motionGestureCollection);
            $this->motionGestureCollection->clear_0();
        } catch (\Throwable $jxN70002) {
            $jcN70002 = \JR::caught($jxN70002);
            if (($jcN70002 instanceof \java\lang\Exception)) {
                $e = $jcN70002;
            $this->logUtil->put_4((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonStrings->EXCEPTION_LABEL)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($ev->getMotionGesture_0()))->toString_0(), $this, 'release', $e);
            } else {
                throw $jxN70002;
            }
        }
    }
    public function onMotionGestureEvent_1($ev) {
        if (($this->isMouseGestureOccurring == false)) {
            return;
        }
        $motionGestureInput = $ev->getMotionGesture_0();
        if ((\JR::same($motionGestureInput, \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->PRESSED))) {
            $this->onPressedMotionGestureEvent_1($ev);
        } else if ((\JR::same($motionGestureInput, \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->RELEASED))) {
            $this->released_1($ev);
        } else {
            if (($this->currentMotionGesture !== $motionGestureInput)) {
                $this->currentMotionGesture = $motionGestureInput;
                $this->motionGestureCollection->add_1($ev->getMotionGesture_0());
            }
        }
    }
}

\org\allbinary\input\motion\gesture\observer\ReleaseControlledMotionGestureListener::jclinit();

