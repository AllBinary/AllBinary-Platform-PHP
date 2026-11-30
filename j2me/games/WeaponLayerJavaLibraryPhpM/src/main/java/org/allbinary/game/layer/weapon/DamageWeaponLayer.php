<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\weapon;

class DamageWeaponLayer extends \org\allbinary\game\layer\weapon\WeaponLayer {
    public static $jci_DamageWeaponLayer = false;

    public static function jclinit() {
        if (self::$jci_DamageWeaponLayer) {
            return;
        }
        self::$jci_DamageWeaponLayer = true;
    }

    public function initFields_DamageWeaponLayer() {
        return $this;
    }
    public function jinit_DamageWeaponLayer_11($name, $remoteInfo, $movement, $animationInterface, $destroyedAnimationInterface, $rectangle, $viewPosition, $username, $actorSessionId, $id, $multiPlayerType) {
        $this->jinit_WeaponLayer_8($name, $remoteInfo, $multiPlayerType, $movement, $animationInterface, $destroyedAnimationInterface, $rectangle, $viewPosition);
        $this->initFields_DamageWeaponLayer();
        $this->setCollidableInferface_1((new \org\allbinary\game\layer\weapon\CollidableDamageWeaponBehavior())->jinit_CollidableDamageWeaponBehavior_1(true));
        return $this;
    }
}

\org\allbinary\game\layer\weapon\DamageWeaponLayer::jclinit();

