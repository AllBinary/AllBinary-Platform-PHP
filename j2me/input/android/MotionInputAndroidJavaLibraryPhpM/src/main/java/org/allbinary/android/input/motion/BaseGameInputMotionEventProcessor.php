<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion;

class BaseGameInputMotionEventProcessor extends \org\allbinary\android\input\motion\MotionEventProcessor {
    public $commonStrings = null;
    public $gameMotionGestureListener = null;
    public static $jci_BaseGameInputMotionEventProcessor = false;

    public static function jclinit() {
        if (self::$jci_BaseGameInputMotionEventProcessor) {
            return;
        }
        self::$jci_BaseGameInputMotionEventProcessor = true;
    }

    public function initFields_BaseGameInputMotionEventProcessor() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_BaseGameInputMotionEventProcessor_0() {
        $this->jinit_MotionEventProcessor_0();
        $this->initFields_BaseGameInputMotionEventProcessor();
        $this->gameMotionGestureListener = (new \org\allbinary\input\motion\gesture\observer\GameMotionGestureListener())->jinit_GameMotionGestureListener_1(\org\allbinary\input\motion\gesture\observer\MotionGestureReceiveInterfaceFactory::getInstance_0());
        $this->addListener_0();
        return $this;
    }
    public function process_1($motionEvent) {
    }
    public function addListener_0() {
        $motionGesturesHandler = \org\allbinary\input\motion\gesture\observer\BasicMotionGesturesHandler::getInstance_0();
        $motionGesturesHandler->addListenerInterface_1($this->gameMotionGestureListener);
    }
}

\org\allbinary\android\input\motion\BaseGameInputMotionEventProcessor::jclinit();

