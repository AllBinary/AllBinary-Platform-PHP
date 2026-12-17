<?php
// Generated Code Do Not Modify
namespace org\allbinary\input;

class TouchJ2ME extends \java\lang\Object_ {
    public $logUtil = null;
    public $DEVICE_ID = 0;
    public $motionRecognizer = null;
    public static $jci_TouchJ2ME = false;

    public static function jclinit() {
        if (self::$jci_TouchJ2ME) {
            return;
        }
        self::$jci_TouchJ2ME = true;
    }

    public function initFields_TouchJ2ME() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->DEVICE_ID = 0;
        $this->motionRecognizer = (new \org\allbinary\input\motion\AllMotionRecognizer())->jinit_AllMotionRecognizer_0();
        return $this;
    }
    public function jinit_TouchJ2ME_0() {
        $this->jinit_Object_0();
        $this->initFields_TouchJ2ME();
        $motionGesturesHandler = $this->motionRecognizer->getMotionGestureRecognizer_0()->getMotionGesturesHandler_0();
        $motionGesturesHandler->addListenerInterface_1((new \org\allbinary\input\motion\gesture\observer\GameMotionGestureListener())->jinit_GameMotionGestureListener_1(\org\allbinary\input\motion\gesture\observer\MotionGestureReceiveInterfaceFactory::getInstance_0()));
        return $this;
    }
    public function pointerDragged_2($x, $y) {
        try {
            $this->motionRecognizer->processDraggedMotionEvent_4($x, $y, $this->DEVICE_ID, 0);
        } catch (\Throwable $jxN68638) {
            $jcN68638 = \JR::caught($jxN68638);
            if (($jcN68638 instanceof \java\lang\Exception)) {
                $e = $jcN68638;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'pointerDragged', $e);
            } else {
                throw $jxN68638;
            }
        }
    }
    public function pointerPressed_2($x, $y) {
        try {
            $this->motionRecognizer->processStartMotionEvent_4($x, $y, $this->DEVICE_ID, 0);
        } catch (\Throwable $jxN68896) {
            $jcN68896 = \JR::caught($jxN68896);
            if (($jcN68896 instanceof \java\lang\Exception)) {
                $e = $jcN68896;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'pointerPressed', $e);
            } else {
                throw $jxN68896;
            }
        }
    }
    public function pointerReleased_2($x, $y) {
        try {
            $this->motionRecognizer->processEndMotionEvent_4($x, $y, $this->DEVICE_ID, 0);
        } catch (\Throwable $jxN69154) {
            $jcN69154 = \JR::caught($jxN69154);
            if (($jcN69154 instanceof \java\lang\Exception)) {
                $e = $jcN69154;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'pointerReleased', $e);
            } else {
                throw $jxN69154;
            }
        }
    }
}

\org\allbinary\input\TouchJ2ME::jclinit();

