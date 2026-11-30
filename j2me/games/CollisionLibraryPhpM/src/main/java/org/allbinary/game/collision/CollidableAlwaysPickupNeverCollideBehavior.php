<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class CollidableAlwaysPickupNeverCollideBehavior extends \org\allbinary\game\collision\CollidableNeverCollideBehavior {
    public static $jci_CollidableAlwaysPickupNeverCollideBehavior = false;

    public static function jclinit() {
        if (self::$jci_CollidableAlwaysPickupNeverCollideBehavior) {
            return;
        }
        self::$jci_CollidableAlwaysPickupNeverCollideBehavior = true;
    }

    public function initFields_CollidableAlwaysPickupNeverCollideBehavior() {
        return $this;
    }
    public function jinit_CollidableAlwaysPickupNeverCollideBehavior_0() {
        $this->jinit_CollidableNeverCollideBehavior_1(true);
        $this->initFields_CollidableAlwaysPickupNeverCollideBehavior();
        return $this;
    }
    public function getCollisionTypeWith_1($layerInterface) {
        return \org\allbinary\game\collision\CollisionTypeFactory::getInstance_0()->PICKUP;
    }
}

\org\allbinary\game\collision\CollidableAlwaysPickupNeverCollideBehavior::jclinit();

