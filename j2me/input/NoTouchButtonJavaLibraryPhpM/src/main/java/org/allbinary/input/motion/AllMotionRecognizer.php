<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion;

class AllMotionRecognizer extends \java\lang\Object_ {
    public $id = 0;
    public static $jci_AllMotionRecognizer = false;
    public static $index = 0;

    public static function jclinit() {
        if (self::$jci_AllMotionRecognizer) {
            return;
        }
        self::$jci_AllMotionRecognizer = true;
    }

    public function initFields_AllMotionRecognizer() {
        return $this;
    }
    public function jinit_AllMotionRecognizer_0() {
        $this->jinit_Object_0();
        $this->initFields_AllMotionRecognizer();
        $this->id = \JR::postInc(self::$index, +1, 'INT');
        return $this;
    }
    public function processStartMotionEvent_4($x, $y, $deviceId, $modifiers) {
    }
    public function processEndMotionEvent_4($x, $y, $deviceId, $modifiers) {
    }
    public function processDraggedMotionEvent_4($x, $y, $deviceId, $modifiers) {
    }
    public function processMovedMotionEvent_4($x, $y, $deviceId, $modifiers) {
    }
    public function processScrolledMotionEvent_4($x, $y, $deviceId, $modifiers) {
    }
    public function getId_0() {
        return $this->id;
    }
}

\org\allbinary\input\motion\AllMotionRecognizer::jclinit();

