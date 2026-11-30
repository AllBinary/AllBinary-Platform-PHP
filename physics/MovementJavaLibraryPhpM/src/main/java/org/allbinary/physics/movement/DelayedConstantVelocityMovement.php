<?php
// Generated Code Do Not Modify
namespace org\allbinary\physics\movement;

class DelayedConstantVelocityMovement extends \org\allbinary\physics\movement\BasicConstantVelocityMovement {
    public $timeDelayHelper = null;
    public static $jci_DelayedConstantVelocityMovement = false;

    public static function jclinit() {
        if (self::$jci_DelayedConstantVelocityMovement) {
            return;
        }
        self::$jci_DelayedConstantVelocityMovement = true;
    }

    public function initFields_DelayedConstantVelocityMovement() {
        $this->timeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(60);
        return $this;
    }
    public function jinit_DelayedConstantVelocityMovement_2($basicDecimal, $velocityProperties) {
        $this->jinit_BasicConstantVelocityMovement_2($basicDecimal, $velocityProperties);
        $this->initFields_DelayedConstantVelocityMovement();
        return $this;
    }
    public function init_3($speedBasicDecimal, $angle, $otherAngle) {
    }
    public function process_1($layer) {
        if ($this->timeDelayHelper->isTime_1(\org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0()->startTime)) {
            parent::process_1($layer);
        }
    }
}

\org\allbinary\physics\movement\DelayedConstantVelocityMovement::jclinit();

