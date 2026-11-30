<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\combat;

class CombatBaseBehavior extends \java\lang\Object_ {
    public $damageableBaseBehavior = null;
    public $destroyableBaseBehavior = null;
    public $readyForExplosion = false;
    public static $jci_CombatBaseBehavior = false;
    public static $NULL_COMBAT_BEHAVIOR = null;

    public static function jclinit() {
        if (self::$jci_CombatBaseBehavior) {
            return;
        }
        self::$jci_CombatBaseBehavior = true;
        self::$NULL_COMBAT_BEHAVIOR = (new \org\allbinary\game\combat\CombatBaseBehavior())->jinit_CombatBaseBehavior_2(\org\allbinary\game\combat\damage\DamageableBaseBehavior::getInstance_0(), \org\allbinary\game\combat\destroy\DestroyableBaseBehavior::getInstance_0());
    }

    public function initFields_CombatBaseBehavior() {
        return $this;
    }
    public function jinit_CombatBaseBehavior_2($damageableBaseBehavior, $destroyableBaseBehavior) {
        $this->jinit_Object_0();
        $this->initFields_CombatBaseBehavior();
        $this->damageableBaseBehavior = $damageableBaseBehavior;
        $this->destroyableBaseBehavior = $destroyableBaseBehavior;
        return $this;
    }
    public function getDamageableBaseBehavior_0() {
        return $this->damageableBaseBehavior;
    }
    public function getDestroyableBaseBehavior_0() {
        return $this->destroyableBaseBehavior;
    }
    public function isReadyForExplosion_0() {
        return $this->readyForExplosion;
    }
    public function setReadyForExplosion_1($readyForExplosion) {
        $this->readyForExplosion = $readyForExplosion;
    }
}

\org\allbinary\game\combat\CombatBaseBehavior::jclinit();

