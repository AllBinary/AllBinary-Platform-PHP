<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class Aggression extends \java\lang\Object_ {
    public $ram = null;
    public $projectile = null;
    public $drops = null;
    public static $jci_Aggression = false;

    public static function jclinit() {
        if (self::$jci_Aggression) {
            return;
        }
        self::$jci_Aggression = true;
    }

    public function initFields_Aggression() {
        $this->ram = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(0);
        $this->projectile = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(0);
        $this->drops = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(0);
        return $this;
    }
    public function jinit_Aggression_3($ram, $projectile, $drops) {
        $this->jinit_Object_0();
        $this->initFields_Aggression();
        $this->setRam_1($ram);
        $this->setProjectile_1($projectile);
        $this->setDrops_1($drops);
        return $this;
    }
    public function getRam_0() {
        return $this->ram;
    }
    public function setRam_1($ram) {
        $this->ram = $ram;
    }
    public function getProjectile_0() {
        return $this->projectile;
    }
    public function setProjectile_1($projectile) {
        $this->projectile = $projectile;
    }
    public function getDrops_0() {
        return $this->drops;
    }
    public function setDrops_1($drops) {
        $this->drops = $drops;
    }
}

\org\allbinary\game\layer\Aggression::jclinit();

