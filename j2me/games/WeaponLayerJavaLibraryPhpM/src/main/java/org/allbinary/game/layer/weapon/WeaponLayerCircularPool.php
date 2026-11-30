<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\weapon;

class WeaponLayerCircularPool extends \org\allbinary\layer\AllBinaryLayerCircularPool {
    public static $jci_WeaponLayerCircularPool = false;

    public static function jclinit() {
        if (self::$jci_WeaponLayerCircularPool) {
            return;
        }
        self::$jci_WeaponLayerCircularPool = true;
    }

    public function initFields_WeaponLayerCircularPool() {
        return $this;
    }
    public function jinit_WeaponLayerCircularPool_0() {
        $this->jinit_AllBinaryLayerCircularPool_0();
        $this->initFields_WeaponLayerCircularPool();
        return $this;
    }
    public function getInstanceWeaponLayer_8($sourceLayerInterface, $x, $y, $z, $angle, $otherAngle, $weaponProperties, $scoreable) {
        $weaponLayer = parent::getNextInstance_0();
        $weaponLayer->initXYZ_3($x, $y, $z);
        $weaponLayer->init_5($sourceLayerInterface, $angle, $otherAngle, $weaponProperties, $scoreable);
        return $weaponLayer;
    }
}

\org\allbinary\game\layer\weapon\WeaponLayerCircularPool::jclinit();

