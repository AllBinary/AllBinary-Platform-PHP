<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion;

class TrackballGameInputMotionEventProcessor extends \org\allbinary\android\input\motion\MotionEventProcessor {
    public $logUtil = null;
    public $listener = null;
    public $commonStrings = null;
    public static $jci_TrackballGameInputMotionEventProcessor = false;
    public static $PROCESSOR = null;

    public static function jclinit() {
        if (self::$jci_TrackballGameInputMotionEventProcessor) {
            return;
        }
        self::$jci_TrackballGameInputMotionEventProcessor = true;
        self::$PROCESSOR = (new \org\allbinary\android\input\motion\TrackballGameInputMotionEventProcessor())->jinit_TrackballGameInputMotionEventProcessor_0();
    }

    public function initFields_TrackballGameInputMotionEventProcessor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->listener = (new \org\allbinary\game\input\motion\action\SingleKeyPressGameKeyFromMotionGestureEventListener())->jinit_SingleKeyPressGameKeyFromMotionGestureEventListener_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$PROCESSOR;
    }
    public function jinit_TrackballGameInputMotionEventProcessor_0() {
        $this->jinit_MotionEventProcessor_0();
        $this->initFields_TrackballGameInputMotionEventProcessor();
        return $this;
    }
    public function process_1($motionEvent) {
        try {
            $x = $motionEvent->getX_0();
            $y = $motionEvent->getY_0();
            if (($x < 0.0)) {
                $this->listener->onCompleteMotionGestureInputEvent_1(\org\allbinary\input\motion\trackball\action\LeftTrackballInputToGameKeyEventAction::getInstance_0());
            } else if (($x > 0.0)) {
                $this->listener->onCompleteMotionGestureInputEvent_1(\org\allbinary\input\motion\trackball\action\RightTrackballInputToGameKeyEventAction::getInstance_0());
            }
            if (($y < 0.0)) {
                $this->listener->onCompleteMotionGestureInputEvent_1(\org\allbinary\input\motion\trackball\action\UpTrackballInputToGameKeyEventAction::getInstance_0());
            } else if (($y > 0.0)) {
                $this->listener->onCompleteMotionGestureInputEvent_1(\org\allbinary\input\motion\trackball\action\DownTrackballInputToGameKeyEventAction::getInstance_0());
            }
        } catch (\Throwable $jxN68674) {
            $jcN68674 = \JR::caught($jxN68674);
            if (($jcN68674 instanceof \java\lang\Exception)) {
                $e = $jcN68674;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
            } else {
                throw $jxN68674;
            }
        }
    }
}

\org\allbinary\android\input\motion\TrackballGameInputMotionEventProcessor::jclinit();

