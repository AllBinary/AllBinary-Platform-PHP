<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\pickup;

class PickupLayerCircularStaticPool extends \org\allbinary\layer\AllBinaryLayerCircularPool {
    public static $jci_PickupLayerCircularStaticPool = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_PickupLayerCircularStaticPool) {
            return;
        }
        self::$jci_PickupLayerCircularStaticPool = true;
        self::$SINGLETON = (new \org\allbinary\game\layer\pickup\PickupLayerCircularStaticPool())->jinit_PickupLayerCircularStaticPool_0();
    }

    public function initFields_PickupLayerCircularStaticPool() {
        return $this;
    }
    public function jinit_PickupLayerCircularStaticPool_0() {
        $this->jinit_AllBinaryLayerCircularPool_0();
        $this->initFields_PickupLayerCircularStaticPool();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function getInstanceXYZ_4($pickedUpLayerInterfaceFactoryInterface, $x, $y, $z) {
        $pickupLayer = $this->getNextInstance_0();
        $pickupLayer->initXYZ_3($x, $y, $z);
        $pickupLayer->init_2($pickedUpLayerInterfaceFactoryInterface, $pickedUpLayerInterfaceFactoryInterface->getAnimationInterface_0());
        return $pickupLayer;
    }
}

\org\allbinary\game\layer\pickup\PickupLayerCircularStaticPool::jclinit();

