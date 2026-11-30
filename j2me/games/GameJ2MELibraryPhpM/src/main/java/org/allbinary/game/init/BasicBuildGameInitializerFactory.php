<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\init;

class BasicBuildGameInitializerFactory extends \java\lang\Object_ implements \org\allbinary\game\init\GameInitializationInterfaceFactoryInterface {
    public static $jci_BasicBuildGameInitializerFactory = false;
    public static $NULL_BASE_BUILD_GMAE_INITIALIZER_FACTORY = null;

    public static function jclinit() {
        if (self::$jci_BasicBuildGameInitializerFactory) {
            return;
        }
        self::$jci_BasicBuildGameInitializerFactory = true;
        self::$NULL_BASE_BUILD_GMAE_INITIALIZER_FACTORY = (new \org\allbinary\game\init\BasicBuildGameInitializerFactory())->jinit_BasicBuildGameInitializerFactory_0();
    }

    public function initFields_BasicBuildGameInitializerFactory() {
        return $this;
    }

    public function jinit_BasicBuildGameInitializerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicBuildGameInitializerFactory();
        return $this;
    }
    public function getInstance_0() {
        return \org\allbinary\game\init\BaseGameInitialization::$NULL_BASE_GAME_INITIALIZATION;
    }
}

\org\allbinary\game\init\BasicBuildGameInitializerFactory::jclinit();

