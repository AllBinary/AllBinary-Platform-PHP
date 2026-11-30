<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class CollidableNeverCollideBehaviorFactory extends \org\allbinary\game\collision\CollidableBaseBehaviorFactory {
    public $instance = null;
    public static $jci_CollidableNeverCollideBehaviorFactory = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_CollidableNeverCollideBehaviorFactory) {
            return;
        }
        self::$jci_CollidableNeverCollideBehaviorFactory = true;
        self::$instanceC = (new \org\allbinary\game\collision\CollidableNeverCollideBehaviorFactory())->jinit_CollidableNeverCollideBehaviorFactory_0();
    }

    public function initFields_CollidableNeverCollideBehaviorFactory() {
        $this->instance = (new \org\allbinary\game\collision\CollidableNeverCollideBehavior())->jinit_CollidableNeverCollideBehavior_1(false);
        return $this;
    }

    public function jinit_CollidableNeverCollideBehaviorFactory_0() {
        $this->jinit_CollidableBaseBehaviorFactory_0();
        $this->initFields_CollidableNeverCollideBehaviorFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function createBehavior_0() {
        return $this->instance;
    }
}

\org\allbinary\game\collision\CollidableNeverCollideBehaviorFactory::jclinit();

