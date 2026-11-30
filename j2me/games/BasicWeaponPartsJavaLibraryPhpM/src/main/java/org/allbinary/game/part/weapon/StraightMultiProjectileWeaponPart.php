<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\part\weapon;

class StraightMultiProjectileWeaponPart extends \org\allbinary\game\part\weapon\BasicWeaponPart {
    public $weaponLayerCircularStaticPool = null;
    public $total = 0;
    public $noDecimalTrigTable = null;
    public static $jci_StraightMultiProjectileWeaponPart = false;

    public static function jclinit() {
        if (self::$jci_StraightMultiProjectileWeaponPart) {
            return;
        }
        self::$jci_StraightMultiProjectileWeaponPart = true;
    }

    public function initFields_StraightMultiProjectileWeaponPart() {
        $this->noDecimalTrigTable = \org\allbinary\math\NoDecimalTrigTable::getInstance_0();
        return $this;
    }
    public static function createStraightMultiProjectileWeaponPart_2($animationInterface, $weaponLayerCircularStaticPool) {
        return (new \org\allbinary\game\part\weapon\StraightMultiProjectileWeaponPart())->jinit_StraightMultiProjectileWeaponPart_7($animationInterface, \org\allbinary\layer\AllBinaryLayer::$NULL_ALLBINARY_LAYER, $weaponLayerCircularStaticPool, 2, \org\allbinary\game\combat\weapon\WeaponProperties::$NULL_WEAPON_PROPERTIES, \org\allbinary\game\score\NoScoreable::getInstance_0(), \org\allbinary\graphics\RelativeRelationship::$NULL_RELATIVE_RELATIONSHIP);
    }
    public function jinit_StraightMultiProjectileWeaponPart_7($animationInterface, $sourceLayerInterface, $weaponLayerCircularStaticPool, $total, $weaponProperties, $scoreableInterface, $relativeRelationship) {
        $this->jinit_BasicWeaponPart_5($animationInterface, $sourceLayerInterface, $weaponProperties, $scoreableInterface, $relativeRelationship);
        $this->initFields_StraightMultiProjectileWeaponPart();
        $this->total = $total;
        $this->weaponLayerCircularStaticPool = $weaponLayerCircularStaticPool;
        return $this;
    }
    public function processScore_5($allbinaryLayerManager, $angle, $otherAngle, $weaponProperties, $scoreableInterface) {
        $sourceLayerInterface = $this->getOwnerLayerInterface_0();
        $reducedWidth = (\JR::idiv(\JR::i32($sourceLayerInterface->getWidth_0() * 8), 10));
        $halfWidth = (\JR::shr($reducedWidth, 1));
        $x = $this->relativeRelationship->getX_0();
        $y = $this->relativeRelationship->getY_0();
        $sine = 0;
        $beamX = 0;
        $cosine = 0;
        $beamY = 0;
        $weaponLayer = null;
        $increment = \JR::idiv($reducedWidth, (\JR::i32($this->total - 1)));
        $next = \JR::i32(-$halfWidth);
        $index = 0;
        for (; ($index < $this->total); $index = \JR::i32($index + 1)) {
            $sine = (\JR::lmul($next, $this->noDecimalTrigTable->sin_1($angle)));
            $beamX = \JR::i32((\JR::ldiv($sine, $this->noDecimalTrigTable->SCALE)));
            $cosine = (\JR::lmul($next, $this->noDecimalTrigTable->cos_1($angle)));
            $beamY = \JR::i32(-\JR::i32((\JR::ldiv($cosine, $this->noDecimalTrigTable->SCALE))));
            $weaponLayer = $this->weaponLayerCircularStaticPool->getInstanceWeaponLayer_8($sourceLayerInterface, \JR::i32($x + $beamX), \JR::i32($y + $beamY), 0, $angle, $otherAngle, $weaponProperties, $scoreableInterface);
            $allbinaryLayerManager->append_1($weaponLayer);
            $next = \JR::i32($next + $increment);
        }
    }
}

\org\allbinary\game\part\weapon\StraightMultiProjectileWeaponPart::jclinit();

