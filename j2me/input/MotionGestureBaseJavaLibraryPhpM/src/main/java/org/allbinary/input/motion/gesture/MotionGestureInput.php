<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture;

class MotionGestureInput extends \org\allbinary\game\input\Input {
    public static $jci_MotionGestureInput = false;

    public static function jclinit() {
        if (self::$jci_MotionGestureInput) {
            return;
        }
        self::$jci_MotionGestureInput = true;
    }

    public function initFields_MotionGestureInput() {
        return $this;
    }
    public function jinit_MotionGestureInput_2($id, $name) {
        $this->jinit_Input_2($id, $name);
        $this->initFields_MotionGestureInput();
        $inputFactory = \org\allbinary\game\input\InputFactory::getInstance_0();
        $inputFactory->add_2($this->getId_0(), $this);
        return $this;
    }
}

\org\allbinary\input\motion\gesture\MotionGestureInput::jclinit();

