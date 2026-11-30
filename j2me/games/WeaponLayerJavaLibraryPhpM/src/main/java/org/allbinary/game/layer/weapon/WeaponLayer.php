<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\weapon;

class WeaponLayer extends \org\allbinary\game\multiplayer\layer\MultiPlayerGameLayer implements \org\allbinary\game\tick\TickableInterface {
    public $animationInterface = null;
    public $initAnimationInterface = null;
    public $destroyedAnimationInterface = null;
    public $sourceLayerInterface = null;
    public $totalDamage = 0;
    public $initDamage = 0;
    public $destroyed = false;
    public $scoreableInterface = null;
    public $movement = null;
    public $weaponProperties = null;
    public $multiPlayerType = 0;
    public $collidableWeaponBehavior = null;
    public static $jci_WeaponLayer = false;

    public static function jclinit() {
        if (self::$jci_WeaponLayer) {
            return;
        }
        self::$jci_WeaponLayer = true;
    }

    public function initFields_WeaponLayer() {
        $this->animationInterface = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
        $this->sourceLayerInterface = \org\allbinary\layer\AllBinaryLayer::$NULL_ALLBINARY_LAYER;
        $this->destroyed = true;
        $this->scoreableInterface = \org\allbinary\game\score\NoScoreable::getInstance_0();
        $this->weaponProperties = \org\allbinary\game\combat\weapon\WeaponProperties::$NULL_WEAPON_PROPERTIES;
        $this->collidableWeaponBehavior = \org\allbinary\game\layer\weapon\CollidableWeaponBehavior::getNullInstance_0();
        return $this;
    }
    public function jinit_WeaponLayer_8($name, $remoteInfo, $multiPlayerType, $movement, $animationInterface, $destroyedAnimationInterface, $rectangle, $viewPosition) {
        $this->jinit_MultiPlayerGameLayer_5($remoteInfo, \org\allbinary\game\identification\BasicGroupFactory::getInstance_0()->NONE_ARRAY, $name, $rectangle, $viewPosition);
        $this->initFields_WeaponLayer();
        $this->initAnimationInterface = $animationInterface;
        $this->setAnimationInterface_1($animationInterface);
        $this->destroyedAnimationInterface = $destroyedAnimationInterface;
        $this->movement = $movement;
        $this->multiPlayerType = $multiPlayerType;
        return $this;
    }
    public function setCollidableInferface_1($collidableInferface) {
        parent::setCollidableInferface_1($collidableInferface);
        $this->collidableWeaponBehavior = $this->getCollidableInferface_0();
    }
    public function initXYZ_3($x, $y, $z) {
        $this->x = $x;
        $this->y = $y;
        $this->z = $z;
    }
    public function init_5($sourceLayerInterface, $angle, $otherAngle, $weaponProperties, $scoreable) {
        $this->setWeaponPropertiesP_1($weaponProperties);
        $this->setReadyForExplosion_1(false);
        $this->setAnimationInterface_1($this->getInitAnimationInterfaceP_0());
        $this->setOwnerLayerInterface_1($sourceLayerInterface);
        $this->collidableWeaponBehavior->init_1($sourceLayerInterface);
        $this->setGroupInterfaces_0();
        if (($scoreable !== null)) {
            $this->scoreableInterface = $scoreable;
        }
        $this->totalDamage = 0;
        $this->initDamage = $weaponProperties->getDamage_0();
        $this->setDestroyed_1(false);
        $this->movement->init_3($weaponProperties->getSpeed_0(), $angle, $otherAngle);
    }
    public function setGroupInterfaces_0() {
        $basicGroupFactory = \org\allbinary\game\identification\BasicGroupFactory::getInstance_0();
        if ((\JR::same($this->sourceLayerInterface->getGroupInterface_0()[0], $basicGroupFactory->ENEMY))) {
            $this->setGroupInterface_1($basicGroupFactory->ENEMY_ARRAY);
        } else {
            $this->setGroupInterface_1($this->sourceLayerInterface->getGroupInterface_0());
        }
    }
    public function processTick_1($allBinaryLayerManager) {
        if (($this->isExhausted_0() && (!$this->isDestroyed_0()))) {
            if ($this->isReadyForExplosion_0()) {
                $indexedAnimationInterface = $this->getAnimationInterface_0();
                $currentFrame = $indexedAnimationInterface->getFrame_0();
                if (($currentFrame < \JR::i32($indexedAnimationInterface->getAnimationSize_0() - 1))) {
                    $indexedAnimationInterface->nextFrame_0();
                } else {
                    $this->setDestroyed_1(true);
                }
            } else {
                $collidableWeaponBehavior = $this->getCollidableInferface_0();
                if ($collidableWeaponBehavior->isCollided_0()) {
                    $this->setAnimationInterface_1($this->destroyedAnimationInterface);
                    $this->getMovement_0()->stop_0();
                    $this->setReadyForExplosion_1(true);
                } else {
                    $this->setDestroyed_1(true);
                }
            }
        }
        $this->movement->process_1($this);
        $this->totalDamage = \JR::i32($this->totalDamage + $this->weaponProperties->getDissipation_0());
    }
    public function isDestroyed_0() {
        return $this->destroyed;
    }
    public function damage_2($damage, $damageType) {
        $this->totalDamage = \JR::i32($this->totalDamage + \JR::i32($damage * $damage));
    }
    public function givePoints_1($total) {
        $this->scoreableInterface->addPoints_1(\JR::i32(\org\allbinary\game\configuration\GameConfigurationUtil::getInstance_0()->getCompetitionValue_0() * $total));
    }
    public function isExhausted_0() {
        if ((($this->totalDamage > $this->getInitDamage_0()) || ($this->totalDamage < 0))) {
            return true;
        } else {
            return false;
        }
    }
    public function getDamage_1($damageType) {
        if ((!$this->isExhausted_0())) {
            $total = \JR::i32($this->getInitDamage_0() - $this->totalDamage);
            $this->givePoints_1($total);
            return $total;
        }
        return 0;
    }
    public function setDestroyed_1($destroyed) {
        $this->destroyed = $destroyed;
        if ($this->isDestroyed_0()) {
            $this->scoreableInterface = \org\allbinary\game\score\NoScoreable::getInstance_0();
            \org\allbinary\game\combat\destroy\DestroyedLayerProcessor::getInstance_0()->add_1($this);
        }
    }
    public function getInitDamage_0() {
        return $this->initDamage;
    }
    public function setAnimationInterface_1($animationInterface) {
        $this->animationInterface = $animationInterface;
    }
    public function getAnimationInterface_0() {
        return $this->animationInterface;
    }
    public function getInitAnimationInterfaceP_0() {
        return $this->initAnimationInterface;
    }
    public function setInitAnimationInterfaceP_1($initAnimationInterface) {
        $this->initAnimationInterface = $initAnimationInterface;
    }
    public function getDestroyedAnimationInterface_0() {
        return $this->destroyedAnimationInterface;
    }
    public function getOwnerLayerInterface_0() {
        return $this->sourceLayerInterface;
    }
    public function setOwnerLayerInterface_1($sourceLayerInterface) {
        $this->sourceLayerInterface = $sourceLayerInterface;
    }
    public function paint_1($graphics) {
        $viewPosition = $this->getViewPosition_0();
        $this->animationInterface->paintXY_3($graphics, \JR::i32($viewPosition->getX_0() - $this->getHalfWidth_0()), \JR::i32($viewPosition->getY_0() - $this->getHalfHeight_0()));
    }
    public function paintThreed_1($graphics) {
        $viewPosition = $this->getViewPosition_0();
        $this->animationInterface->paintThreedXYZ_4($graphics, \JR::i32($viewPosition->getX_0() - $this->getHalfWidth_0()), \JR::i32($viewPosition->getY_0() - $this->getHalfHeight_0()), \JR::i32($viewPosition->getZ_0() - $this->getHalfDepth_0()));
    }
    public function getMovement_0() {
        return $this->movement;
    }
    public function setMovement_1($movement) {
        $this->movement = $movement;
    }
    public function getType_0() {
        return \org\allbinary\game\layer\weapon\WeaponLayer::getStaticType_0();
    }
    public static function getStaticType_0() {
        return 0;
    }
    public function getMultiPlayerType_0() {
        return $this->multiPlayerType;
    }
    public function setWeaponPropertiesP_1($weaponProperties) {
        $this->weaponProperties = $weaponProperties;
    }
    public function getWeaponPropertiesP_0() {
        return $this->weaponProperties;
    }
    public function implmentsTickableInterface_0() {
        return true;
    }
    public function set_1_GL($gl) {
        $this->initAnimationInterface->set_1($gl);
    }
    public function set_1_CombatProperties($a1) {
        return parent::set_1_CombatProperties($a1);
    }
    public function set_1_CombatUpdatePlayer($a1) {
        return parent::set_1_CombatUpdatePlayer($a1);
    }
    public function set_1($a1) {
        if (\JR::isA($a1, 'CombatProperties')) {
            return $this->set_1_CombatProperties($a1);
        }
        if (\JR::isA($a1, 'CombatUpdatePlayer')) {
            return $this->set_1_CombatUpdatePlayer($a1);
        }
        return $this->set_1_GL($a1);
    }
}

\org\allbinary\game\layer\weapon\WeaponLayer::jclinit();

