<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\weapon;

class TempExplosionWeaponLayer extends \org\allbinary\game\layer\weapon\SimpleWeaponLayer {
    public $weaponProperties = null;
    public $timeDelayHelper = null;
    public static $jci_TempExplosionWeaponLayer = false;

    public static function jclinit() {
        if (self::$jci_TempExplosionWeaponLayer) {
            return;
        }
        self::$jci_TempExplosionWeaponLayer = true;
    }

    public function initFields_TempExplosionWeaponLayer() {
        $this->weaponProperties = (new \org\allbinary\game\combat\weapon\WeaponProperties())->jinit_WeaponProperties_5(-1, -1, 0, 1000, \JR::i16(0));
        $this->timeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(0);
        return $this;
    }
    public function jinit_TempExplosionWeaponLayer_6($name, $movement, $animationInterface, $rectangle, $viewPosition, $timeDelay) {
        $this->jinit_SimpleWeaponLayer_8($name, \org\allbinary\game\multiplayer\layer\RemoteInfo::$REMOTE_INFO, -1, $movement, $animationInterface, \org\allbinary\game\layer\weapon\SimpleWeaponLayer::createDestroyed_0(), $rectangle, $viewPosition);
        $this->initFields_TempExplosionWeaponLayer();
        $this->timeDelayHelper->delay = $timeDelay;
        return $this;
    }
    public function processTick_1($allBinaryLayerManager) {
        if ($this->timeDelayHelper->isTime_1(\org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0()->startTime)) {
            $this->getCollidableInferface_0()->collide_2($this, $this);
            $this->totalDamage = \JR::i32($this->getInitDamage_0() + 1);
        }
        parent::processTick_1($allBinaryLayerManager);
    }
}

\org\allbinary\game\layer\weapon\TempExplosionWeaponLayer::jclinit();

