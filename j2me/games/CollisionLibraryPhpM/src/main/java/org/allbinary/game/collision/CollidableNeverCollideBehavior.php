<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class CollidableNeverCollideBehavior extends \org\allbinary\game\collision\CollidableBaseBehavior {
    public static $jci_CollidableNeverCollideBehavior = false;

    public static function jclinit() {
        if (self::$jci_CollidableNeverCollideBehavior) {
            return;
        }
        self::$jci_CollidableNeverCollideBehavior = true;
    }

    public function initFields_CollidableNeverCollideBehavior() {
        return $this;
    }
    public function jinit_CollidableNeverCollideBehavior_1($isCollidable) {
        $this->jinit_CollidableBaseBehavior_1($isCollidable);
        $this->initFields_CollidableNeverCollideBehavior();
        return $this;
    }
    public function isCollision_2($ownerLayer, $allbinaryCollidableLayer) {
        return false;
    }
    public function collide_2($ownerLayer, $allbinaryCollidableLayer) {
    }
    public function collideInterface_2($ownerLayer, $collidableInterfaceCompositeInterface) {
    }
    public function isCollisionInterface_2($ownerLayer, $collidableInterfaceCompositeInterface) {
        return false;
    }
}

\org\allbinary\game\collision\CollidableNeverCollideBehavior::jclinit();

