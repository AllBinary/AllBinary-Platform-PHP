<?php
// Generated Code Do Not Modify
namespace org\allbinary\physics\movement;

class SimpleGravityVelocityMovement extends \org\allbinary\physics\movement\BasicConstantVelocityMovement {
    public $gravityUtil = null;
    public static $jci_SimpleGravityVelocityMovement = false;

    public static function jclinit() {
        if (self::$jci_SimpleGravityVelocityMovement) {
            return;
        }
        self::$jci_SimpleGravityVelocityMovement = true;
    }

    public function initFields_SimpleGravityVelocityMovement() {
        $this->gravityUtil = \org\allbinary\game\physics\acceleration\GravityUtil::getInstance_0();
        return $this;
    }
    public function jinit_SimpleGravityVelocityMovement_1($speedBasicDecimal) {
        $this->jinit_BasicConstantVelocityMovement_2($speedBasicDecimal, (new \org\allbinary\game\physics\velocity\VelocityProperties())->jinit_VelocityProperties_2(\JR::i32($speedBasicDecimal->getUnscaled_0()), \JR::i32($speedBasicDecimal->getUnscaled_0())));
        $this->initFields_SimpleGravityVelocityMovement();
        return $this;
    }
    public function process_1($layer) {
        $this->gravityUtil->process_2($this->getVelocityProperties_0(), $this->gravityUtil->GAME_GRAVITY_VELOCITY);
        parent::process_1($layer);
    }
}

\org\allbinary\physics\movement\SimpleGravityVelocityMovement::jclinit();

