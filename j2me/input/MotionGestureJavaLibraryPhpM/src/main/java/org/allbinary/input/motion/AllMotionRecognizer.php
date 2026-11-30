<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion;

class AllMotionRecognizer extends \org\allbinary\input\motion\MotionRecognizer {
    public $logUtil = null;
    public $motionGestureRecognizer = null;
    public $touchButtonProcessing = false;
    public $touchButtonRecognizer = null;
    public $id = 0;
    public $lastX = 0;
    public $lastY = 0;
    public static $jci_AllMotionRecognizer = false;
    public static $index = 0;
    public static $pointCircularPool = null;

    public static function jclinit() {
        if (self::$jci_AllMotionRecognizer) {
            return;
        }
        self::$jci_AllMotionRecognizer = true;
        self::$pointCircularPool = (new \org\allbinary\graphics\GPointCircularPool())->jinit_GPointCircularPool_1(40);
    }

    public function initFields_AllMotionRecognizer() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->touchButtonProcessing = false;
        return $this;
    }
    public function jinit_AllMotionRecognizer_0() {
        $this->jinit_MotionRecognizer_0();
        $this->initFields_AllMotionRecognizer();
        $this->id = \JR::postInc(self::$index, +1, 'INT');
        $this->motionGestureRecognizer = (new \org\allbinary\input\motion\gesture\MotionGestureRecognizer())->jinit_MotionGestureRecognizer_1($this->id);
        $this->touchButtonRecognizer = (new \org\allbinary\input\motion\button\TouchButtonRecognizer())->jinit_TouchButtonRecognizer_0();
        return $this;
    }
    public function processStartMotionEvent_4($x, $y, $deviceId, $modifiers) {
        if ($this->touchButtonRecognizer->pressTouchButtonInput_3($x, $y, $deviceId)) {
            $this->touchButtonProcessing = true;
        }
        if ((!$this->touchButtonProcessing)) {
            $point = self::$pointCircularPool->getNextInstance_0();
            $point->setX_1($x);
            $point->setY_1($y);
            $this->motionGestureRecognizer->processPressedMotionEvent_3($point, $deviceId, $modifiers);
        }
    }
    public function processEndMotionEvent_4($x, $y, $deviceId, $modifiers) {
        if ($this->touchButtonRecognizer->releaseTouchButtonInput_3($x, $y, $deviceId)) {
        }
        if ((!$this->touchButtonProcessing)) {
            $point = self::$pointCircularPool->getNextInstance_0();
            $point->setX_1($x);
            $point->setY_1($y);
            $this->motionGestureRecognizer->processReleasedMotionEvent_3($point, $deviceId, $modifiers);
        }
        if ($this->touchButtonProcessing) {
            $this->touchButtonProcessing = false;
        }
    }
    public function processDraggedMotionEvent_4($x, $y, $deviceId, $modifiers) {
        if ($this->touchButtonProcessing) {
            $this->touchButtonRecognizer->pressTouchButtonInput_3($x, $y, $deviceId);
        }
        if ((!$this->touchButtonProcessing)) {
            $point = self::$pointCircularPool->getNextInstance_0();
            $point->setX_1($x);
            $point->setY_1($y);
            $this->motionGestureRecognizer->processDraggedMotionEvent_3($point, $deviceId, $modifiers);
        }
    }
    public function processMovedMotionEvent_4($x, $y, $deviceId, $modifiers) {
        if ((($x != $this->lastX) || ($y != $this->lastY))) {
            $this->lastX = $x;
            $this->lastY = $y;
            $point = self::$pointCircularPool->getNextInstance_0();
            $point->setX_1($x);
            $point->setY_1($y);
            $this->motionGestureRecognizer->processMovedMotionEvent_3($point, $deviceId, $modifiers);
        }
    }
    public function processScrolledMotionEvent_4($x, $y, $deviceId, $modifiers) {
        $point = self::$pointCircularPool->getNextInstance_0();
        $point->setX_1($x);
        $point->setY_1($y);
        $this->motionGestureRecognizer->processScrolledMotionEvent_3($point, $deviceId, $modifiers);
    }
    public function getMotionGestureRecognizer_0() {
        return $this->motionGestureRecognizer;
    }
}

\org\allbinary\input\motion\AllMotionRecognizer::jclinit();

