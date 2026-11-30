<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class CollidableBaseBehaviorFactory extends \java\lang\Object_ implements \org\allbinary\game\collision\CollidableBaseBehaviorFactoryInterface {
    public static $jci_CollidableBaseBehaviorFactory = false;

    public static function jclinit() {
        if (self::$jci_CollidableBaseBehaviorFactory) {
            return;
        }
        self::$jci_CollidableBaseBehaviorFactory = true;
    }

    public function initFields_CollidableBaseBehaviorFactory() {
        return $this;
    }

    public function jinit_CollidableBaseBehaviorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CollidableBaseBehaviorFactory();
        return $this;
    }
    public function createBehavior_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\game\collision\CollidableBaseBehaviorFactory::jclinit();

