<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion\api1;

class GameInputMotionEventProcessorAPI1 extends \org\allbinary\android\input\motion\BaseGameInputMotionEventProcessor {
    public $logUtil = null;
    public $motionRecognizer = null;
    public static $jci_GameInputMotionEventProcessorAPI1 = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameInputMotionEventProcessorAPI1) {
            return;
        }
        self::$jci_GameInputMotionEventProcessorAPI1 = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_GameInputMotionEventProcessorAPI1() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->motionRecognizer = (new \org\allbinary\input\motion\AllMotionRecognizer())->jinit_AllMotionRecognizer_0();
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\android\input\motion\api1\GameInputMotionEventProcessorAPI1())->jinit_GameInputMotionEventProcessorAPI1_0();
        }
        return self::$instance;
    }
    public function jinit_GameInputMotionEventProcessorAPI1_0() {
        $this->jinit_BaseGameInputMotionEventProcessor_0();
        $this->initFields_GameInputMotionEventProcessorAPI1();
        return $this;
    }
    public function process_1($motionEvent) {
        try {
            $x = \JR::d2i($motionEvent->getX_0());
            $y = \JR::d2i($motionEvent->getY_0());
            $action = $motionEvent->getAction_0();
            if (($action == \android\view\MotionEvent::$ACTION_DOWN)) {
                $this->motionRecognizer->processStartMotionEvent_4($x, $y, $motionEvent->getDeviceId_0(), 0);
            } else if ((($action == \android\view\MotionEvent::$ACTION_UP) || ($action == \android\view\MotionEvent::$ACTION_CANCEL))) {
                $this->motionRecognizer->processEndMotionEvent_4($x, $y, $motionEvent->getDeviceId_0(), 0);
            } else if (($action == \android\view\MotionEvent::$ACTION_MOVE)) {
                $this->motionRecognizer->processDraggedMotionEvent_4($x, $y, $motionEvent->getDeviceId_0(), 0);
            }
        } catch (\Throwable $jxN68505) {
            $jcN68505 = \JR::caught($jxN68505);
            if (($jcN68505 instanceof \java\lang\Exception)) {
                $e = $jcN68505;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
            } else {
                throw $jxN68505;
            }
        }
    }
}

\org\allbinary\android\input\motion\api1\GameInputMotionEventProcessorAPI1::jclinit();

