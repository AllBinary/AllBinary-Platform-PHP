<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class CollidableVehicleBehavior extends \org\allbinary\game\layer\special\CollidableDestroyableDamageableBehavior {
    public $totalImpactVelocity = 0;
    public $halfImpactVelocityX = 0;
    public $halfImpactVelocityY = 0;
    public static $jci_CollidableVehicleBehavior = false;

    public static function jclinit() {
        if (self::$jci_CollidableVehicleBehavior) {
            return;
        }
        self::$jci_CollidableVehicleBehavior = true;
    }

    public function initFields_CollidableVehicleBehavior() {
        $this->totalImpactVelocity = 0;
        return $this;
    }
    public function jinit_CollidableVehicleBehavior_1($collidable) {
        $this->jinit_CollidableDestroyableDamageableBehavior_1($collidable);
        $this->initFields_CollidableVehicleBehavior();
        return $this;
    }
    public function collide_2($ownerLayer, $collidableInterfaceCompositeInterface) {
        $collisionTypeFactory = \org\allbinary\game\collision\CollisionTypeFactory::getInstance_0();
        $collisionType = $collidableInterfaceCompositeInterface->getCollidableInferface_0()->getCollisionTypeWith_1($ownerLayer);
        if ((\JR::same($collisionType, $collisionTypeFactory->PICKUP))) {
            $collidableDestroyableDamageableLayer = ($ownerLayer);
            $collidableDestroyableDamageableLayer->getPickupBehavior_0()->doPickupLayer_1($collidableInterfaceCompositeInterface);
        } else if ((\JR::same($collisionType, $collisionTypeFactory->COLLISION))) {
            parent::collide_2($ownerLayer, $collidableInterfaceCompositeInterface);
        } else {
            $this->collideVehicle_2($ownerLayer, $collidableInterfaceCompositeInterface);
        }
    }
    public function collideInterface_2($ownerLayer, $collidableInterfaceCompositeInterface) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2('Don\'t Use Interface Version It Is Slower', $this);
    }
    public function collideVehicle_2($ownerLayer, $vehiclePropertiesCompositeInterface) {
        $ownerVehicleLayerInterface = ($ownerLayer);
        $ownerVehicleProperties = $ownerVehicleLayerInterface->getVehicleProperties_0();
        $vehicleProperties = $vehiclePropertiesCompositeInterface->getVehicleProperties_0();
        $impactVelocityX = \JR::arith('MINUS', $ownerVehicleProperties->getVelocityProperties_0()->getVelocityXBasicDecimalP_0()->getUnscaled_0(), $vehicleProperties->getVelocityProperties_0()->getVelocityXBasicDecimalP_0()->getUnscaled_0());
        $impactVelocityY = \JR::arith('MINUS', $ownerVehicleProperties->getVelocityProperties_0()->getVelocityYBasicDecimalP_0()->getUnscaled_0(), $vehicleProperties->getVelocityProperties_0()->getVelocityYBasicDecimalP_0()->getUnscaled_0());
        if (($impactVelocityX != 0)) {
            $this->halfImpactVelocityX = (\JR::lshr($impactVelocityX, 1));
            $ownerVehicleProperties->getVelocityProperties_0()->getVelocityXBasicDecimalP_0()->addlong_1($this->halfImpactVelocityX);
            $vehicleProperties->getVelocityProperties_0()->getVelocityXBasicDecimalP_0()->addlong_1($this->halfImpactVelocityX);
        } else {
        }
        if (($impactVelocityY != 0)) {
            $this->halfImpactVelocityY = (\JR::lshr($impactVelocityY, 1));
            $ownerVehicleProperties->getVelocityProperties_0()->getVelocityYBasicDecimalP_0()->addlong_1($this->halfImpactVelocityY);
            $vehicleProperties->getVelocityProperties_0()->getVelocityXBasicDecimalP_0()->addlong_1($this->halfImpactVelocityY);
        } else {
        }
        $this->collideFriction_1($ownerVehicleLayerInterface);
        $this->collideFriction_1($vehiclePropertiesCompositeInterface);
        $this->totalImpactVelocity = \JR::ladd($impactVelocityX, $impactVelocityY);
    }
    public function collideFriction_1($vehiclePropertiesCompositeInterface) {
        $vehicleFrictionProperties = $vehiclePropertiesCompositeInterface->getVehicleProperties_0()->getVehicleFrictionProperties_0();
        $vehiclePropertiesCompositeInterface->getVehicleProperties_0()->getVehicleFrictionProperties_0()->friction_2($vehiclePropertiesCompositeInterface->getVehicleProperties_0()->getVelocityProperties_0(), $vehicleFrictionProperties->getCrashFrictionNominator_0());
    }
}

\org\allbinary\game\layer\CollidableVehicleBehavior::jclinit();

