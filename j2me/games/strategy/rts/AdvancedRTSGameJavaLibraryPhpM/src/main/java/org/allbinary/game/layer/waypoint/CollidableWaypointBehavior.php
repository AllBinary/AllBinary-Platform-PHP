<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class CollidableWaypointBehavior extends \org\allbinary\game\layer\CollidableRTSBehavior {
    public static $jci_CollidableWaypointBehavior = false;

    public static function jclinit() {
        if (self::$jci_CollidableWaypointBehavior) {
            return;
        }
        self::$jci_CollidableWaypointBehavior = true;
    }

    public function initFields_CollidableWaypointBehavior() {
        return $this;
    }
    public function jinit_CollidableWaypointBehavior_1($collidable) {
        $this->jinit_CollidableRTSBehavior_1($collidable);
        $this->initFields_CollidableWaypointBehavior();
        return $this;
    }
    public function isCollision_2($ownerLayer, $collisionLayer) {
        return false;
    }
    public function collide_2($ownerLayer, $collisionLayer) {
    }
    public function isCollisionInterface_2($ownerLayer, $collidableInterface) {
        return false;
    }
    public function collideInterface_2($ownerLayer, $collidableInterface) {
    }
}

\org\allbinary\game\layer\waypoint\CollidableWaypointBehavior::jclinit();

