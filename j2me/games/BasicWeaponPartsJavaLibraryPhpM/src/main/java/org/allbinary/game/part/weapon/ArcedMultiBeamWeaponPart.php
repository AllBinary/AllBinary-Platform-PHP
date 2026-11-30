<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\part\weapon;

class ArcedMultiBeamWeaponPart extends \org\allbinary\game\part\weapon\BasicWeaponPart {
    public $weaponLayerCircularStaticPool = null;
    public $total = 0;
    public $TOTAL_ANGLE = 0;
    public static $jci_ArcedMultiBeamWeaponPart = false;

    public static function jclinit() {
        if (self::$jci_ArcedMultiBeamWeaponPart) {
            return;
        }
        self::$jci_ArcedMultiBeamWeaponPart = true;
    }

    public function initFields_ArcedMultiBeamWeaponPart() {
        $this->TOTAL_ANGLE = \JR::d2i(\org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE);
        return $this;
    }
    public function jinit_ArcedMultiBeamWeaponPart_7($animationInterface, $sourceLayerInterface, $weaponLayerCircularStaticPool, $total, $weaponProperties, $scoreableInterface, $relativeRelationship) {
        $this->jinit_BasicWeaponPart_5($animationInterface, $sourceLayerInterface, $weaponProperties, $scoreableInterface, $relativeRelationship);
        $this->initFields_ArcedMultiBeamWeaponPart();
        $this->total = $total;
        $this->weaponLayerCircularStaticPool = $weaponLayerCircularStaticPool;
        return $this;
    }
    public function processScore_5($allbinaryLayerManager, $angle, $otherAngle, $weaponProperties, $scoreableInterface) {
        $increment = \JR::i16((\JR::idiv((\JR::i32($this->total - 1)), $this->TOTAL_ANGLE)));
        $minAngle = \JR::i16((\JR::i32($angle - (\JR::shr((\JR::i32($increment * $this->total)), 1)))));
        $next = 0;
        $weaponLayer = null;
        $index = 0;
        for (; ($index < $this->total); $index = \JR::i32($index + 1)) {
            $weaponLayer = $this->weaponLayerCircularStaticPool->getInstanceWeaponLayer_8($this->getOwnerLayerInterface_0(), $this->relativeRelationship->getX_0(), $this->relativeRelationship->getY_0(), 0, (\JR::i32($minAngle + $increment)), $otherAngle, $weaponProperties, $scoreableInterface);
            $allbinaryLayerManager->append_1($weaponLayer);
            $next = \JR::i32($next + $increment);
        }
    }
}

\org\allbinary\game\part\weapon\ArcedMultiBeamWeaponPart::jclinit();

