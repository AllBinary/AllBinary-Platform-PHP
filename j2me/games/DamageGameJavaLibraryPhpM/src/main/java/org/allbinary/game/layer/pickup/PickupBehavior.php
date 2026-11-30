<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\pickup;

class PickupBehavior extends \java\lang\Object_ implements \org\allbinary\game\layer\pickup\PickupBehaviorInterface {
    public $logUtil = null;
    public $countedIndex = 0;
    public $ownerLayerInterface = null;
    public static $jci_PickupBehavior = false;
    public static $NULL_PICKUP_BEHAVIOR = null;

    public static function jclinit() {
        if (self::$jci_PickupBehavior) {
            return;
        }
        self::$jci_PickupBehavior = true;
        self::$NULL_PICKUP_BEHAVIOR = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_PickupBehavior() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getNullInstance_0() {
        if ((\JR::same(self::$NULL_PICKUP_BEHAVIOR, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$NULL_PICKUP_BEHAVIOR = (new \org\allbinary\game\layer\pickup\PickupBehavior())->jinit_PickupBehavior_2(\org\allbinary\game\layer\CollidableCompositeLayer::getNullInstance_0(), 0);
        }
        return self::$NULL_PICKUP_BEHAVIOR;
    }
    public function jinit_PickupBehavior_2($ownerLayerInterface, $countedIndex) {
        $this->jinit_Object_0();
        $this->initFields_PickupBehavior();
        $this->ownerLayerInterface = $ownerLayerInterface;
        $this->countedIndex = $countedIndex;
        return $this;
    }
    public function doPickup_1($pickupProcessorInterface) {
        try {
            $healthInterfaceCompositeInterface = $this->ownerLayerInterface;
            if ($healthInterfaceCompositeInterface->getHealthInterface_0()->isAlive_0()) {
                $pickupProcessorInterface->process_1($this->ownerLayerInterface);
            }
        } catch (\Throwable $jxN72895) {
            $jcN72895 = \JR::caught($jxN72895);
            if (($jcN72895 instanceof \java\lang\Exception)) {
                $e = $jcN72895;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'doPickup', $e);
            } else {
                throw $jxN72895;
            }
        }
    }
    public function doPickupLayer_1($pickupLayerInterface) {
        try {
            $pickedUpLayerInterfaceFactoryInterface = $pickupLayerInterface->getPickedUpLayerInterfaceFactoryInterface_0();
            $pickedUpLayerType = $pickedUpLayerInterfaceFactoryInterface->getPickedUpLayerType_0();
            $pickedUpLayerTypeFactory = \org\allbinary\game\layer\pickup\PickedUpLayerTypeFactory::getInstance_0();
            if (((((\JR::same($pickedUpLayerType, $pickedUpLayerTypeFactory->BEAM)) || (\JR::same($pickedUpLayerType, $pickedUpLayerTypeFactory->MINE))) || (\JR::same($pickedUpLayerType, $pickedUpLayerTypeFactory->PROJECTILE))) || (\JR::same($pickedUpLayerType, $pickedUpLayerTypeFactory->ENHANCEMENT)))) {
                $this->add_1($pickedUpLayerInterfaceFactoryInterface);
            } else if ((\JR::same($pickedUpLayerInterfaceFactoryInterface->getPickedUpLayerType_0(), $pickedUpLayerTypeFactory->PART))) {
                $collidableDestroyableDamageableLayer = $this->ownerLayerInterface;
                $collidableDestroyableDamageableLayer->addPart_1($pickedUpLayerInterfaceFactoryInterface);
            } else if ((\JR::same($pickedUpLayerType, $pickedUpLayerTypeFactory->NONE))) {
            } else {
                $pickupProcessorInterface = $pickedUpLayerInterfaceFactoryInterface;
                $this->doPickup_1($pickupProcessorInterface);
            }
            $pickupLayerInterface->setPickedUp_0();
        } catch (\Throwable $jxN73246) {
            $jcN73246 = \JR::caught($jxN73246);
            if (($jcN73246 instanceof \java\lang\Exception)) {
                $e = $jcN73246;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($commonStrings->EXCEPTION, $this, 'doPickup', $e);
            } else {
                throw $jxN73246;
            }
        }
    }
    public function add_1($countedPickedUpLayerInterfaceFactoryInterface) {
        $partIndex = \JR::i32($countedPickedUpLayerInterfaceFactoryInterface->getId_0() + $this->countedIndex);
        $this->addAt_2($countedPickedUpLayerInterfaceFactoryInterface, $partIndex);
    }
    public function addAt_2($countedPickedUpLayerInterfaceFactoryInterface, $partIndex) {
        $collidableDestroyableDamageableLayer = $this->ownerLayerInterface;
        $countedLayerInterfaceFactory = $collidableDestroyableDamageableLayer->getPartInterfaceArray_0()[$partIndex];
        $countedLayerInterfaceFactory->setTotal_1(\JR::i32($countedLayerInterfaceFactory->getTotal_0() + $countedPickedUpLayerInterfaceFactoryInterface->getTotal_0()));
    }
    public function getFirstAvailableCountedLayerInterfaceFactory_1($pickedUpLayerTypeArray) {
        $collidableDestroyableDamageableLayer = $this->ownerLayerInterface;
        $partInterfaceArray = $collidableDestroyableDamageableLayer->getPartInterfaceArray_0();
        $size = \count($partInterfaceArray);
        $nextCountedLayerInterfaceFactory = null;
        $countedPickedUpLayerInterfaceFactory = null;
        $index = $this->countedIndex;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextCountedLayerInterfaceFactory = $collidableDestroyableDamageableLayer->getPartInterfaceArray_0()[$index];
            $countedPickedUpLayerInterfaceFactory = $nextCountedLayerInterfaceFactory->getCountedPickedUpLayerInterfaceFactory_0();
            $index2 = \count($pickedUpLayerTypeArray);
            for (; (\JR::preInc($index2, -1, 'INT') >= 0); ) {
                if ((\JR::same($countedPickedUpLayerInterfaceFactory->getPickedUpLayerType_0(), $pickedUpLayerTypeArray[$index2]))) {
                    if (($nextCountedLayerInterfaceFactory->getTotal_0() > 0)) {
                        return $nextCountedLayerInterfaceFactory;
                    }
                }
            }
        }
        return \org\allbinary\game\part\CountedLayerInterfaceFactoryPart::$NULL_COUNTED_LAYER_INTERFACE_FACTORY;
    }
    public function getCountedLayerInterfaceFactoryForSlot_1($slotIndex) {
        $currentSlot = 0;
        $collidableDestroyableDamageableLayer = $this->ownerLayerInterface;
        $partInterfaceArray = $collidableDestroyableDamageableLayer->getPartInterfaceArray_0();
        $size = \count($partInterfaceArray);
        $nextCountedLayerInterfaceFactory = null;
        $index = $this->countedIndex;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextCountedLayerInterfaceFactory = $collidableDestroyableDamageableLayer->getPartInterfaceArray_0()[$index];
            if (($nextCountedLayerInterfaceFactory->getTotal_0() > 0)) {
                if (($currentSlot == $slotIndex)) {
                    return $nextCountedLayerInterfaceFactory;
                } else {
                    $currentSlot = \JR::i32($currentSlot + 1);
                }
            }
        }
        return \org\allbinary\game\part\CountedLayerInterfaceFactoryPart::$NULL_COUNTED_LAYER_INTERFACE_FACTORY;
    }
    public function getCountedIndex_0() {
        return $this->countedIndex;
    }
}

\org\allbinary\game\layer\pickup\PickupBehavior::jclinit();

