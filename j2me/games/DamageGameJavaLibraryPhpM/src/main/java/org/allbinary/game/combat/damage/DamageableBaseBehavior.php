<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\combat\damage;

class DamageableBaseBehavior extends \java\lang\Object_ implements \org\allbinary\game\combat\damage\DamageableInterface {
    public static $jci_DamageableBaseBehavior = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DamageableBaseBehavior) {
            return;
        }
        self::$jci_DamageableBaseBehavior = true;
        self::$instance = (new \org\allbinary\game\combat\damage\DamageableBaseBehavior())->jinit_DamageableBaseBehavior_0();
    }

    public function initFields_DamageableBaseBehavior() {
        return $this;
    }

    public function jinit_DamageableBaseBehavior_0() {
        $this->jinit_Object_0();
        $this->initFields_DamageableBaseBehavior();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getName_0() {
        return \JR::getClass($this)->getName_0();
    }
    public function damage_2($damage, $damageType) {
    }
    public function getDamage_1($damageType) {
        return 6000;
    }
}

\org\allbinary\game\combat\damage\DamageableBaseBehavior::jclinit();

