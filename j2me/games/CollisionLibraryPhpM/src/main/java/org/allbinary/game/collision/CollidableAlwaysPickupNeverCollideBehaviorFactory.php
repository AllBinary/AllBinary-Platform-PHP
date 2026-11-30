<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class CollidableAlwaysPickupNeverCollideBehaviorFactory extends \org\allbinary\game\collision\CollidableBaseBehaviorFactory {
    public $instance = null;
    public static $jci_CollidableAlwaysPickupNeverCollideBehaviorFactory = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_CollidableAlwaysPickupNeverCollideBehaviorFactory) {
            return;
        }
        self::$jci_CollidableAlwaysPickupNeverCollideBehaviorFactory = true;
        self::$instanceC = (new \org\allbinary\game\collision\CollidableAlwaysPickupNeverCollideBehaviorFactory())->jinit_CollidableAlwaysPickupNeverCollideBehaviorFactory_0();
    }

    public function initFields_CollidableAlwaysPickupNeverCollideBehaviorFactory() {
        $this->instance = (new \org\allbinary\game\collision\CollidableAlwaysPickupNeverCollideBehavior())->jinit_CollidableAlwaysPickupNeverCollideBehavior_0();
        return $this;
    }

    public function jinit_CollidableAlwaysPickupNeverCollideBehaviorFactory_0() {
        $this->jinit_CollidableBaseBehaviorFactory_0();
        $this->initFields_CollidableAlwaysPickupNeverCollideBehaviorFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function createBehavior_0() {
        return $this->instance;
    }
}

\org\allbinary\game\collision\CollidableAlwaysPickupNeverCollideBehaviorFactory::jclinit();

