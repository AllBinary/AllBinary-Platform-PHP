<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\weapon;

class CollidableWeaponBehavior extends \org\allbinary\game\layer\special\CollidableDestroyableDamageableBehavior {
    public $collided = false;
    public $collisionHelper = null;
    public static $jci_CollidableWeaponBehavior = false;
    public static $NULL_COLLIDABLE_WEAPON_BEHAVIOR = null;

    public static function jclinit() {
        if (self::$jci_CollidableWeaponBehavior) {
            return;
        }
        self::$jci_CollidableWeaponBehavior = true;
        self::$NULL_COLLIDABLE_WEAPON_BEHAVIOR = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_CollidableWeaponBehavior() {
        return $this;
    }
    public static function getNullInstance_0() {
        if ((\JR::same(self::$NULL_COLLIDABLE_WEAPON_BEHAVIOR, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$NULL_COLLIDABLE_WEAPON_BEHAVIOR = (new \org\allbinary\game\layer\weapon\CollidableWeaponBehavior())->jinit_CollidableWeaponBehavior_1(false);
        }
        return self::$NULL_COLLIDABLE_WEAPON_BEHAVIOR;
    }
    public function jinit_CollidableWeaponBehavior_1($collidable) {
        $this->jinit_CollidableDestroyableDamageableBehavior_1($collidable);
        $this->initFields_CollidableWeaponBehavior();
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
        $ownerDamageableInterface = $ownerLayer;
        $damageableInterface = $collidableInterfaceCompositeInterface;
        $this->damageUtil->process_2($ownerDamageableInterface, $damageableInterface);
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

\org\allbinary\game\layer\weapon\CollidableWeaponBehavior::jclinit();

