<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class RaceTrackFrictionProperties extends \java\lang\Object_ {
    public $ROAD_FRICTION_NOMINATOR = 0;
    public $GROUND_FRICTION_NOMINATOR = 0;
    public static $jci_RaceTrackFrictionProperties = false;

    public static function jclinit() {
        if (self::$jci_RaceTrackFrictionProperties) {
            return;
        }
        self::$jci_RaceTrackFrictionProperties = true;
    }

    public function initFields_RaceTrackFrictionProperties() {
        return $this;
    }
    public function jinit_RaceTrackFrictionProperties_2($roadFriction, $groundFriction) {
        $this->jinit_Object_0();
        $this->initFields_RaceTrackFrictionProperties();
        $this->ROAD_FRICTION_NOMINATOR = \JR::i32(\org\allbinary\game\physics\friction\FrictionData::getFrictionDenominator_0() - $roadFriction);
        $this->GROUND_FRICTION_NOMINATOR = \JR::i32(\org\allbinary\game\physics\friction\FrictionData::getFrictionDenominator_0() - $groundFriction);
        return $this;
    }
    public function getRoadFrictionNominator_0() {
        return $this->ROAD_FRICTION_NOMINATOR;
    }
    public function getGroundFrictionNominator_0() {
        return $this->GROUND_FRICTION_NOMINATOR;
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\RaceTrackFrictionProperties::jclinit();

