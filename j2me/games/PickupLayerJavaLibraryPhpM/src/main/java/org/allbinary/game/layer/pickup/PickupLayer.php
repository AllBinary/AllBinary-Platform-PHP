<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\pickup;

class PickupLayer extends \org\allbinary\game\multiplayer\layer\MultiPlayerGameLayer implements \org\allbinary\game\layer\pickup\PickedUpLayerInterface, \org\allbinary\game\layer\pickup\PickupableInterface {
    public $pickedUpLayerInterfaceFactoryInterface = null;
    public $destroyed = false;
    public $animationInterface = null;
    public static $jci_PickupLayer = false;

    public static function jclinit() {
        if (self::$jci_PickupLayer) {
            return;
        }
        self::$jci_PickupLayer = true;
    }

    public function initFields_PickupLayer() {
        $this->pickedUpLayerInterfaceFactoryInterface = \org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactory::$NULL_COUNTED_PICKUP_LAYER_FACTORY;
        $this->animationInterface = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
        return $this;
    }
    public function jinit_PickupLayer_7($name, $remoteInfo, $total, $pickedUpLayerInterfaceFactoryInterface, $animationInterface, $rectangle, $viewPosition) {
        $this->jinit_MultiPlayerGameLayer_5($remoteInfo, \org\allbinary\game\identification\BasicGroupFactory::getInstance_0()->NONE_ARRAY, $name, $rectangle, $viewPosition);
        $this->initFields_PickupLayer();
        $this->setCollidableInferface_1(\org\allbinary\game\collision\CollidableAlwaysPickupNeverCollideBehaviorFactory::getInstance_0()->createBehavior_0());
        $this->setLayerWidth_1(10);
        $this->setLayerHeight_1(10);
        $this->init_2($pickedUpLayerInterfaceFactoryInterface, $animationInterface);
        return $this;
    }
    public function init_2($pickedUpLayerInterfaceFactoryInterface, $animationInterface) {
        $this->pickedUpLayerInterfaceFactoryInterface = $pickedUpLayerInterfaceFactoryInterface;
        $this->animationInterface = $animationInterface;
        $this->setDestroyed_1(false);
    }
    public function initXYZ_3($x, $y, $z) {
        $this->setPosition_3($x, $y, $z);
    }
    public function paint_1($graphics) {
        $viewPosition = $this->getViewPosition_0();
        $viewX = $viewPosition->getX_0();
        $viewY = $viewPosition->getY_0();
        $this->animationInterface->paintXY_3($graphics, $viewX, $viewY);
    }
    public function paintThreed_1($graphics) {
        $viewPosition = $this->getViewPosition_0();
        $viewX = $viewPosition->getX_0();
        $viewY = $viewPosition->getY_0();
        $this->animationInterface->paintThreedXYZ_4($graphics, $viewX, $viewY, 3);
    }
    public function getPickedUpLayerInterfaceFactoryInterface_0() {
        return $this->pickedUpLayerInterfaceFactoryInterface;
    }
    public function setPickedUp_0() {
        $this->setDestroyed_1(true);
    }
    public function isDestroyed_0() {
        return $this->destroyed;
    }
    public function setDestroyed_1($destroyed) {
        $this->destroyed = $destroyed;
        if ($this->isDestroyed_0()) {
            \org\allbinary\game\combat\destroy\DestroyedLayerProcessor::getInstance_0()->add_1($this);
        }
    }
    public function damage_2($damage, $damageType) {
    }
    public function getDamage_1($damageType) {
        return 0;
    }
    public function set_1_GL($gl) {
        $openGLSurfaceChangedInterface = $this->animationInterface;
        $openGLSurfaceChangedInterface->set_1($gl);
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

\org\allbinary\game\layer\pickup\PickupLayer::jclinit();

