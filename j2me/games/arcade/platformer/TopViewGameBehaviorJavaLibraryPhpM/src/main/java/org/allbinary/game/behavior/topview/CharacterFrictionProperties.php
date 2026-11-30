<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\behavior\topview;

class CharacterFrictionProperties extends \org\allbinary\game\physics\FrictionProperties {
    public $WATER_FRICTION_NOMINATOR = 0;
    public $AIR_FRICTION_NOMINATOR = 0;
    public $COLLISION_FRICTION_NOMINATOR = 0;
    public static $jci_CharacterFrictionProperties = false;

    public static function jclinit() {
        if (self::$jci_CharacterFrictionProperties) {
            return;
        }
        self::$jci_CharacterFrictionProperties = true;
    }

    public function initFields_CharacterFrictionProperties() {
        return $this;
    }
    public function jinit_CharacterFrictionProperties_3($airFriction, $waterFriction, $collisionFriction) {
        $this->jinit_FrictionProperties_0();
        $this->initFields_CharacterFrictionProperties();
        $this->AIR_FRICTION_NOMINATOR = \JR::i32(\org\allbinary\game\physics\friction\FrictionData::getFrictionDenominator_0() - $airFriction);
        $this->COLLISION_FRICTION_NOMINATOR = \JR::i32(\org\allbinary\game\physics\friction\FrictionData::getFrictionDenominator_0() - $collisionFriction);
        $this->WATER_FRICTION_NOMINATOR = \JR::i32(\org\allbinary\game\physics\friction\FrictionData::getFrictionDenominator_0() - $waterFriction);
        return $this;
    }
    public function getWATER_FRICTION_NOMINATOR_0() {
        return $this->WATER_FRICTION_NOMINATOR;
    }
    public function getAIR_FRICTION_NOMINATOR_0() {
        return $this->AIR_FRICTION_NOMINATOR;
    }
    public function getCOLLISION_FRICTION_NOMINATOR_0() {
        return $this->COLLISION_FRICTION_NOMINATOR;
    }
}

\org\allbinary\game\behavior\topview\CharacterFrictionProperties::jclinit();

