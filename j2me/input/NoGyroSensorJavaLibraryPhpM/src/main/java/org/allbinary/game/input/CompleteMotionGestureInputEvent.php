<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class CompleteMotionGestureInputEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject implements \org\allbinary\game\input\CompleteMotionGestureInputInterface {
    public $logUtil = null;
    public $name = null;
    public $motionGestureInput = null;
    public static $jci_CompleteMotionGestureInputEvent = false;

    public static function jclinit() {
        if (self::$jci_CompleteMotionGestureInputEvent) {
            return;
        }
        self::$jci_CompleteMotionGestureInputEvent = true;
    }

    public function initFields_CompleteMotionGestureInputEvent() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->name = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->motionGestureInput = \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->NO_MOTION;
        return $this;
    }
    public function jinit_CompleteMotionGestureInputEvent_2($name, $motionGestureInput) {
        $this->jinit_AllBinaryEventObject_1($motionGestureInput);
        $this->initFields_CompleteMotionGestureInputEvent();
        $this->setName_1($name);
        try {
            $this->setMotionGestureInput_1($motionGestureInput);
        } catch (\Throwable $jxN67966) {
            $jcN67966 = \JR::caught($jxN67966);
            if (($jcN67966 instanceof \java\lang\Exception)) {
                $e = $jcN67966;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'InputToGameKeyEventAction', $e);
            } else {
                throw $jxN67966;
            }
        }
        return $this;
    }
    public function setName_1($name) {
        $this->name = $name;
    }
    public function getName_0() {
        return $this->name;
    }
    public function setMotionGestureInput_1($motionGestureInput) {
        $this->motionGestureInput = $motionGestureInput;
    }
    public function getMotionGestureInput_0() {
        return $this->motionGestureInput;
    }
}

\org\allbinary\game\input\CompleteMotionGestureInputEvent::jclinit();

