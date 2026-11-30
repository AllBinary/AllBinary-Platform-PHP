<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\analog;

class AnalogLocationInput extends \java\lang\Object_ {
    public $playerId = 0;
    public $customGPoint = null;
    public $rz = 0;
    public $rightTrigger = 0;
    public $leftTrigger = 0;
    public static $jci_AnalogLocationInput = false;
    public static $NULL_ANALOG_LOCATION_INPUT = null;

    public static function jclinit() {
        if (self::$jci_AnalogLocationInput) {
            return;
        }
        self::$jci_AnalogLocationInput = true;
        self::$NULL_ANALOG_LOCATION_INPUT = (new \org\allbinary\game\input\analog\AnalogLocationInput())->jinit_AnalogLocationInput_1(-1);
    }

    public function initFields_AnalogLocationInput() {
        return $this;
    }
    public function jinit_AnalogLocationInput_1($playerId) {
        $this->jinit_Object_0();
        $this->initFields_AnalogLocationInput();
        $this->playerId = $playerId;
        $this->customGPoint = (new \org\allbinary\graphics\CustomGPoint())->jinit_CustomGPoint_3(0, 0, 0);
        return $this;
    }
    public function getPlayerId_0() {
        return $this->playerId;
    }
    public function getCustomGPoint_0() {
        return $this->customGPoint;
    }
    public function getRz_0() {
        return $this->rz;
    }
    public function setRz_1($rz) {
        $this->rz = $rz;
    }
    public function getRightTrigger_0() {
        return $this->rightTrigger;
    }
    public function setRightTrigger_1($rightTrigger) {
        $this->rightTrigger = $rightTrigger;
    }
    public function getLeftTrigger_0() {
        return $this->leftTrigger;
    }
    public function setLeftTrigger_1($leftTrigger) {
        $this->leftTrigger = $leftTrigger;
    }
}

\org\allbinary\game\input\analog\AnalogLocationInput::jclinit();

