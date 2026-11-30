<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\pickup;

class PickedUpLayerInterfaceFactory extends \org\allbinary\game\layer\pickup\PickedUpLayerInterfaceFactoryBase {
    public $pickedUpLayerType = null;
    public $iconLayer = null;
    public $animationInterface = null;
    public static $jci_PickedUpLayerInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_PickedUpLayerInterfaceFactory) {
            return;
        }
        self::$jci_PickedUpLayerInterfaceFactory = true;
    }

    public function initFields_PickedUpLayerInterfaceFactory() {
        return $this;
    }
    public function jinit_PickedUpLayerInterfaceFactory_3($pickeUpLayerType, $iconLayer, $animationInterface) {
        $this->jinit_PickedUpLayerInterfaceFactoryBase_0();
        $this->initFields_PickedUpLayerInterfaceFactory();
        $this->pickedUpLayerType = $pickeUpLayerType;
        $this->animationInterface = $animationInterface;
        $this->iconLayer = $iconLayer;
        return $this;
    }
    public function getIconLayer_0() {
        return $this->iconLayer;
    }
    public function getAnimationInterface_0() {
        return $this->animationInterface;
    }
    public function getPickedUpLayerType_0() {
        return $this->pickedUpLayerType;
    }
}

\org\allbinary\game\layer\pickup\PickedUpLayerInterfaceFactory::jclinit();

