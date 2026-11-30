<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture\observer;

class GameMotionGestureListener extends \java\lang\Object_ implements \org\allbinary\input\motion\gesture\observer\MotionGestureEventListener {
    public $logUtil = null;
    public $commonStrings = null;
    public $motionGestureCollection = null;
    public $touchGestureCollection = null;
    public $signed = null;
    public static $jci_GameMotionGestureListener = false;

    public static function jclinit() {
        if (self::$jci_GameMotionGestureListener) {
            return;
        }
        self::$jci_GameMotionGestureListener = true;
    }

    public function initFields_GameMotionGestureListener() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->motionGestureCollection = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->touchGestureCollection = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_GameMotionGestureListener_1($signed) {
        $this->jinit_Object_0();
        $this->initFields_GameMotionGestureListener();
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
        $this->touchGestureCollection->add_1($ev->getMotionGesture_0());
    }
    public function released_1($ev) {
        try {
            $this->touchGestureCollection->add_1($ev->getMotionGesture_0());
            $this->signed->onMotionGestureCompleted_1($this->touchGestureCollection);
            $this->touchGestureCollection->clear_0();
        } catch (\Throwable $jxN69850) {
            $jcN69850 = \JR::caught($jxN69850);
            if (($jcN69850 instanceof \java\lang\Exception)) {
                $e = $jcN69850;
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->commonStrings->EXCEPTION_LABEL);
            $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($ev->getMotionGesture_0()));
            $this->logUtil->put_4($stringBuffer->toString_0(), $this, 'release', $e);
            } else {
                throw $jxN69850;
            }
        }
    }
    public function onScrolledMotionGestureEvent_1($motionGestureEvent) {
    }
    public function onMotionGestureEvent_1($ev) {
        try {
            $motionGestureInput = $ev->getMotionGesture_0();
            if ((\JR::same($motionGestureInput, \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->PRESSED))) {
                $this->onPressedMotionGestureEvent_1($ev);
            } else if ((\JR::same($motionGestureInput, \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->RELEASED))) {
                $this->released_1($ev);
            } else {
                $this->motionGestureCollection->add_1($motionGestureInput);
                $this->signed->onMotionGestureCompleted_1($this->motionGestureCollection);
                $this->motionGestureCollection->clear_0();
                $this->touchGestureCollection->clear_0();
            }
        } catch (\Throwable $jxN70319) {
            $jcN70319 = \JR::caught($jxN70319);
            if (($jcN70319 instanceof \java\lang\Exception)) {
                $e = $jcN70319;
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->commonStrings->EXCEPTION_LABEL);
            $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($ev->getMotionGesture_0()));
            $this->logUtil->put_4($stringBuffer->toString_0(), $this, 'onMotionGestureEvent', $e);
            } else {
                throw $jxN70319;
            }
        }
    }
}

\org\allbinary\input\motion\gesture\observer\GameMotionGestureListener::jclinit();

