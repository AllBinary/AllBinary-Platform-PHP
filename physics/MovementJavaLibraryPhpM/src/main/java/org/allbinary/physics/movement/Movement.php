<?php
// Generated Code Do Not Modify
namespace org\allbinary\physics\movement;

class Movement extends \java\lang\Object_ implements \org\allbinary\physics\movement\MovementInterface {
    public static $jci_Movement = false;

    public static function jclinit() {
        if (self::$jci_Movement) {
            return;
        }
        self::$jci_Movement = true;
    }

    public function initFields_Movement() {
        return $this;
    }
    public function jinit_Movement_0() {
        $this->jinit_Object_0();
        $this->initFields_Movement();
        return $this;
    }
    public function init_3($speedBasicDecimal, $angle, $otherAngle) {
    }
    public function process_1($layer) {
    }
    public function stop_0() {
    }
}

\org\allbinary\physics\movement\Movement::jclinit();

