<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\weapon;

class SimpleWeaponLayer extends \org\allbinary\game\layer\weapon\WeaponLayer {
    public static $jci_SimpleWeaponLayer = false;

    public static function jclinit() {
        if (self::$jci_SimpleWeaponLayer) {
            return;
        }
        self::$jci_SimpleWeaponLayer = true;
    }

    public function initFields_SimpleWeaponLayer() {
        return $this;
    }
    public static function createDestroyed_0() {
        return \org\allbinary\animation\FeaturedAnimationInterfaceFactoryInterfaceFactory::getInstance_0()->getProcedural_1(\org\allbinary\game\combat\damage\ExplosionResources::getInstance_0()->THIRD_EXPLOSION_RESOURCE)->getInstanceAnimation_1(\org\allbinary\animation\NullIndexedAnimationFactory::getFactoryInstance_0()->getInstance_1(0));
    }
    public function jinit_SimpleWeaponLayer_8($name, $remoteInfo, $multiPlayerType, $movement, $animationInterface, $destroyedAnimationInterface, $rectangle, $viewPosition) {
        $this->jinit_WeaponLayer_8($name, $remoteInfo, $multiPlayerType, $movement, $animationInterface, $destroyedAnimationInterface, $rectangle, $viewPosition);
        $this->initFields_SimpleWeaponLayer();
        $this->setCollidableInferface_1((new \org\allbinary\game\layer\weapon\CollidableWeaponBehavior())->jinit_CollidableWeaponBehavior_1(true));
        return $this;
    }
}

\org\allbinary\game\layer\weapon\SimpleWeaponLayer::jclinit();

