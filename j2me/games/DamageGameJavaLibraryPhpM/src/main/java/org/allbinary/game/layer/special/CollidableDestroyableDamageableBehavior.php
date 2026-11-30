<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class CollidableDestroyableDamageableBehavior extends \org\allbinary\game\collision\CollidableBaseBehavior {
    public $damageUtil = null;
    public static $jci_CollidableDestroyableDamageableBehavior = false;

    public static function jclinit() {
        if (self::$jci_CollidableDestroyableDamageableBehavior) {
            return;
        }
        self::$jci_CollidableDestroyableDamageableBehavior = true;
    }

    public function initFields_CollidableDestroyableDamageableBehavior() {
        $this->damageUtil = \org\allbinary\game\combat\damage\DamageUtil::getInstance_0();
        return $this;
    }
    public function jinit_CollidableDestroyableDamageableBehavior_1($collidable) {
        $this->jinit_CollidableBaseBehavior_1($collidable);
        $this->initFields_CollidableDestroyableDamageableBehavior();
        return $this;
    }
    public function isCollision_2($ownerLayer, $collisionLayer) {
        if ((!\JR::same($ownerLayer->getGroupInterface_0()[0], $collisionLayer->getGroupInterface_0()[0]))) {
            return parent::isCollision_2($ownerLayer, $collisionLayer);
        }
        return false;
    }
    public function collide_2($ownerLayer, $collidableInterfaceCompositeInterface) {
        $ownerCollidableDestroyableDamageableLayer = $ownerLayer;
        $collidableDestroyableDamageableLayer = $collidableInterfaceCompositeInterface;
        $ownerCollidableDestroyableDamageableLayer->damage_2($collidableDestroyableDamageableLayer->getDamage_1(0), 0);
    }
    public function isCollisionInterface_2($ownerLayer, $collidableInterfaceCompositeInterface) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2('No Longer Used', $this);
        return false;
    }
    public function collideInterface_2($ownerLayer, $collidableInterfaceCompositeInterface) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2('No Longer Used', $this);
    }
}

\org\allbinary\game\layer\special\CollidableDestroyableDamageableBehavior::jclinit();

