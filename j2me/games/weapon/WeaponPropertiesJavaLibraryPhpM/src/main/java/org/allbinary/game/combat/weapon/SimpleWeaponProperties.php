<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\combat\weapon;

class SimpleWeaponProperties extends \java\lang\Object_ {
    public $damage = 0;
    public $dissipation = 0;
    public $range = 0;
    public static $jci_SimpleWeaponProperties = false;

    public static function jclinit() {
        if (self::$jci_SimpleWeaponProperties) {
            return;
        }
        self::$jci_SimpleWeaponProperties = true;
    }

    public function initFields_SimpleWeaponProperties() {
        return $this;
    }

    public function jinit_SimpleWeaponProperties_0() {
        $this->jinit_Object_0();
        $this->initFields_SimpleWeaponProperties();
        return $this;
    }
    public function set_1($simpleWeaponProperties) {
        $this->setDamage_1($simpleWeaponProperties->getDamage_0());
        $this->setDissipation_1($simpleWeaponProperties->getDissipation_0());
        $this->setRange_1($simpleWeaponProperties->getRange_0());
    }
    public function setDamage_1($damage) {
        $this->damage = $damage;
    }
    public function getDamage_0() {
        return $this->damage;
    }
    public function setDissipation_1($dissipation) {
        $this->dissipation = $dissipation;
    }
    public function getDissipation_0() {
        return $this->dissipation;
    }
    public function getRange_0() {
        return $this->range;
    }
    public function setRange_1($range) {
        $this->range = $range;
    }
}

\org\allbinary\game\combat\weapon\SimpleWeaponProperties::jclinit();

