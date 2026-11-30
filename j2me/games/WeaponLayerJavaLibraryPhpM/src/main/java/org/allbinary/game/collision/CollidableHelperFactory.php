<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class CollidableHelperFactory extends \java\lang\Object_ {
    public static $jci_CollidableHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_CollidableHelperFactory) {
            return;
        }
        self::$jci_CollidableHelperFactory = true;
    }

    public function initFields_CollidableHelperFactory() {
        return $this;
    }

    public function jinit_CollidableHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CollidableHelperFactory();
        return $this;
    }
    public static function getInstance_0() {
        if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\GameFeatureFactory::getInstance_0()->COLLISIONS_WITH_SOURCE)) {
            return (new \org\allbinary\game\collision\CollisionHelper())->jinit_CollisionHelper_1(\org\allbinary\layer\AllBinaryLayer::$NULL_ALLBINARY_LAYER);
        } else {
            return (new \org\allbinary\game\collision\SourceCollisionHelper())->jinit_SourceCollisionHelper_1(\org\allbinary\layer\AllBinaryLayer::$NULL_ALLBINARY_LAYER);
        }
    }
}

\org\allbinary\game\collision\CollidableHelperFactory::jclinit();

