<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\weapon;

class CollidableDamageWeaponBehavior extends \org\allbinary\game\layer\special\CollidableDestroyableDamageableBehavior {
    public $collided = false;
    public $collisionHelper = null;
    public static $jci_CollidableDamageWeaponBehavior = false;

    public static function jclinit() {
        if (self::$jci_CollidableDamageWeaponBehavior) {
            return;
        }
        self::$jci_CollidableDamageWeaponBehavior = true;
    }

    public function initFields_CollidableDamageWeaponBehavior() {
        return $this;
    }
    public function jinit_CollidableDamageWeaponBehavior_1($collidable) {
        $this->jinit_CollidableDestroyableDamageableBehavior_1($collidable);
        $this->initFields_CollidableDamageWeaponBehavior();
        $this->setCollided_1(false);
        $this->setCollidable_1(true);
        $this->collisionHelper = \org\allbinary\game\collision\CollidableHelperFactory::getInstance_0();
        return $this;
    }
    public function init_1($sourceLayerInterface) {
        $this->setCollided_1(false);
        $this->collisionHelper->setOwnerLayerInterface_1($sourceLayerInterface);
    }
    public function isCollision_2($ownerLayer, $collisionLayer) {
        if ($this->collisionHelper->isCollidable_1($collisionLayer)) {
            if ((!\JR::same($ownerLayer->getGroupInterface_0()[0], $collisionLayer->getGroupInterface_0()[0]))) {
                return parent::isCollision_2($ownerLayer, $collisionLayer);
            }
        }
        return false;
    }
    public function collide_2($ownerLayer, $collisionLayer) {
        parent::collide_2($ownerLayer, $collisionLayer);
        $this->collided = true;
    }
    public function isCollisionInterface_2($ownerLayer, $collidableInterfaceCompositeInterface) {
        if ($this->collisionHelper->isCollidable_1($collidableInterfaceCompositeInterface)) {
            $layerInterface = $collidableInterfaceCompositeInterface;
            if ((!\JR::same($ownerLayer->getGroupInterface_0()[0], $layerInterface->getGroupInterface_0()[0]))) {
                if ($this->layerCollisionUtil->isCollision_2($ownerLayer, $layerInterface)) {
                    return true;
                }
            }
        }
        return false;
    }
    public function collideInterface_2($ownerLayer, $collidableInterfaceCompositeInterface) {
        $this->damageUtil->process_2($ownerLayer, $collidableInterfaceCompositeInterface);
        $this->collided = true;
    }
    public function getCollisionTypeWith_1($layerInterface) {
        return \org\allbinary\game\collision\CollisionTypeFactory::getInstance_0()->COLLISION;
    }
    public function isCollided_0() {
        return $this->collided;
    }
    public function setCollided_1($collided) {
        $this->collided = $collided;
    }
}

\org\allbinary\game\layer\weapon\CollidableDamageWeaponBehavior::jclinit();

