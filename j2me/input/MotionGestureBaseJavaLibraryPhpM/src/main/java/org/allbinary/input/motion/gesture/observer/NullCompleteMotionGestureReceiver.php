<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture\observer;

class NullCompleteMotionGestureReceiver extends \java\lang\Object_ implements \org\allbinary\input\motion\gesture\observer\CompleteMotionGestureListenerInterface {
    public $logUtil = null;
    public static $jci_NullCompleteMotionGestureReceiver = false;

    public static function jclinit() {
        if (self::$jci_NullCompleteMotionGestureReceiver) {
            return;
        }
        self::$jci_NullCompleteMotionGestureReceiver = true;
    }

    public function initFields_NullCompleteMotionGestureReceiver() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_NullCompleteMotionGestureReceiver_0() {
        $this->jinit_Object_0();
        $this->initFields_NullCompleteMotionGestureReceiver();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->logUtil->putF_3('Null Gesture Reciever', $this, $commonStrings->CONSTRUCTOR);
        return $this;
    }
    public function onMotionGestureCompleted_1($list) {
    }
}

\org\allbinary\input\motion\gesture\observer\NullCompleteMotionGestureReceiver::jclinit();

