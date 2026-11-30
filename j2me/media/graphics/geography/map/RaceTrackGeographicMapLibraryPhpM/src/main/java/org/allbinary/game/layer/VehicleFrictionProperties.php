<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class VehicleFrictionProperties extends \org\allbinary\game\physics\FrictionProperties {
    public $TIRE_FRICTION_NOMINATOR = 0;
    public $BRAKE_FRICTION_NOMINATOR = 0;
    public $AIR_FRICTION_NOMINATOR = 0;
    public $CRASH_FRICTION_NOMINATOR = 0;
    public static $jci_VehicleFrictionProperties = false;

    public static function jclinit() {
        if (self::$jci_VehicleFrictionProperties) {
            return;
        }
        self::$jci_VehicleFrictionProperties = true;
    }

    public function initFields_VehicleFrictionProperties() {
        return $this;
    }
    public function jinit_VehicleFrictionProperties_4($tireFriction, $brakeFriction, $airFriction, $crashFriction) {
        $this->jinit_FrictionProperties_0();
        $this->initFields_VehicleFrictionProperties();
        $this->TIRE_FRICTION_NOMINATOR = \JR::i32(\org\allbinary\game\physics\friction\FrictionData::getFrictionDenominator_0() - $tireFriction);
        $this->BRAKE_FRICTION_NOMINATOR = \JR::i32(\org\allbinary\game\physics\friction\FrictionData::getFrictionDenominator_0() - $brakeFriction);
        $this->AIR_FRICTION_NOMINATOR = \JR::i32(\org\allbinary\game\physics\friction\FrictionData::getFrictionDenominator_0() - $airFriction);
        $this->CRASH_FRICTION_NOMINATOR = \JR::i32(\org\allbinary\game\physics\friction\FrictionData::getFrictionDenominator_0() - $crashFriction);
        return $this;
    }
    public function getTireFrictionNominator_0() {
        return $this->TIRE_FRICTION_NOMINATOR;
    }
    public function getBrakeFrictionNominator_0() {
        return $this->BRAKE_FRICTION_NOMINATOR;
    }
    public function getAirFrictionNominator_0() {
        return $this->AIR_FRICTION_NOMINATOR;
    }
    public function getCrashFrictionNominator_0() {
        return $this->CRASH_FRICTION_NOMINATOR;
    }
}

\org\allbinary\game\layer\VehicleFrictionProperties::jclinit();

