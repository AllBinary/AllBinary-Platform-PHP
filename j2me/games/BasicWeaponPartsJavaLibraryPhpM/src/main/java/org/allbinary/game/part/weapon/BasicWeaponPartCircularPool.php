<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\part\weapon;

class BasicWeaponPartCircularPool extends \java\lang\Object_ {
    public $basicWeaponPart = null;
    public static $jci_BasicWeaponPartCircularPool = false;
    public static $NULL_BASIC_WEAPON_PART_CIRCULAR_POOL = null;

    public static function jclinit() {
        if (self::$jci_BasicWeaponPartCircularPool) {
            return;
        }
        self::$jci_BasicWeaponPartCircularPool = true;
        self::$NULL_BASIC_WEAPON_PART_CIRCULAR_POOL = (new \org\allbinary\game\part\weapon\BasicWeaponPartCircularPool())->jinit_BasicWeaponPartCircularPool_0();
    }

    public function initFields_BasicWeaponPartCircularPool() {
        $this->basicWeaponPart = \org\allbinary\game\part\weapon\BasicWeaponPart::$NULL_BASIC_WEAPON_PART;
        return $this;
    }

    public function jinit_BasicWeaponPartCircularPool_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicWeaponPartCircularPool();
        return $this;
    }
    public function init_1($basicWeaponPartFactoryInterface) {
        $this->basicWeaponPart = $basicWeaponPartFactoryInterface->getInstance_0();
    }
    public function getInstance_4($sourceLayerInterface, $weaponProperties, $scoreableInterface, $relativeRelationship) {
        $this->basicWeaponPart->init_4($sourceLayerInterface, $weaponProperties, $scoreableInterface, $relativeRelationship);
        return $this->basicWeaponPart;
    }
}

\org\allbinary\game\part\weapon\BasicWeaponPartCircularPool::jclinit();

