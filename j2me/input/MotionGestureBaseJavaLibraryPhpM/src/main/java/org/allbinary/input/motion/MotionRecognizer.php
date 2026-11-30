<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion;

class MotionRecognizer extends \java\lang\Object_ {
    public static $jci_MotionRecognizer = false;

    public static function jclinit() {
        if (self::$jci_MotionRecognizer) {
            return;
        }
        self::$jci_MotionRecognizer = true;
    }

    public function initFields_MotionRecognizer() {
        return $this;
    }

    public function jinit_MotionRecognizer_0() {
        $this->jinit_Object_0();
        $this->initFields_MotionRecognizer();
        return $this;
    }
    public function processStartMotionEvent_4($x, $y, $deviceId, $modifiers) {
    }
    public function processEndMotionEvent_4($x, $y, $deviceId, $modifiers) {
    }
    public function processDraggedMotionEvent_4($x, $y, $deviceId, $modifiers) {
    }
}

\org\allbinary\input\motion\MotionRecognizer::jclinit();

