<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion;

class GestureOnlyMotionRecognizer extends \org\allbinary\input\motion\MotionRecognizer {
    public $motionGestureRecognizer = null;
    public $id = 0;
    public static $jci_GestureOnlyMotionRecognizer = false;
    public static $index = 0;
    public static $pointCircularPool = null;

    public static function jclinit() {
        if (self::$jci_GestureOnlyMotionRecognizer) {
            return;
        }
        self::$jci_GestureOnlyMotionRecognizer = true;
        self::$pointCircularPool = (new \org\allbinary\graphics\GPointCircularPool())->jinit_GPointCircularPool_1(40);
    }

    public function initFields_GestureOnlyMotionRecognizer() {
        return $this;
    }
    public function jinit_GestureOnlyMotionRecognizer_0() {
        $this->jinit_MotionRecognizer_0();
        $this->initFields_GestureOnlyMotionRecognizer();
        $this->id = \JR::postInc(self::$index, +1, 'INT');
        $this->motionGestureRecognizer = (new \org\allbinary\input\motion\gesture\MotionGestureRecognizer())->jinit_MotionGestureRecognizer_1($this->id);
        return $this;
    }
    public function processStartMotionEvent_4($x, $y, $deviceId, $modifiers) {
        $point = self::$pointCircularPool->getNextInstance_0();
        $point->setX_1($x);
        $point->setY_1($y);
        $this->motionGestureRecognizer->processPressedMotionEvent_3($point, $deviceId, $modifiers);
    }
    public function processEndMotionEvent_4($x, $y, $deviceId, $modifiers) {
        $point = self::$pointCircularPool->getNextInstance_0();
        $point->setX_1($x);
        $point->setY_1($y);
        $this->motionGestureRecognizer->processReleasedMotionEvent_3($point, $deviceId, $modifiers);
    }
    public function processDraggedMotionEvent_4($x, $y, $deviceId, $modifiers) {
        $point = self::$pointCircularPool->getNextInstance_0();
        $point->setX_1($x);
        $point->setY_1($y);
        $this->motionGestureRecognizer->processDraggedMotionEvent_3($point, $deviceId, $modifiers);
    }
}

\org\allbinary\input\motion\GestureOnlyMotionRecognizer::jclinit();

