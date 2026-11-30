<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\weapon\mine;

class MineLayerCircularStaticPool extends \java\lang\Object_ {
    public static $jci_MineLayerCircularStaticPool = false;
    public static $WEAPON_LAYER_CIRCULAR_STATIC_POOL = null;

    public static function jclinit() {
        if (self::$jci_MineLayerCircularStaticPool) {
            return;
        }
        self::$jci_MineLayerCircularStaticPool = true;
        self::$WEAPON_LAYER_CIRCULAR_STATIC_POOL = (new \org\allbinary\game\layer\weapon\WeaponLayerCircularPool())->jinit_WeaponLayerCircularPool_0();
    }

    public function initFields_MineLayerCircularStaticPool() {
        return $this;
    }

    public function jinit_MineLayerCircularStaticPool_0() {
        $this->jinit_Object_0();
        $this->initFields_MineLayerCircularStaticPool();
        return $this;
    }
    public static function init_1($viewPositionFactoryInterface) {
        \org\allbinary\game\ag\layer\weapon\mine\MineCountedPickedUpLayerInterfaceFactory::init_0();
        self::$WEAPON_LAYER_CIRCULAR_STATIC_POOL->initAllBinaryLayerCircularPool_2((new \org\allbinary\game\ag\layer\weapon\mine\MineLayerFactory())->jinit_MineLayerFactory_1($viewPositionFactoryInterface), 20);
    }
    public static function getInstance_0() {
        return self::$WEAPON_LAYER_CIRCULAR_STATIC_POOL;
    }
}

\org\allbinary\game\ag\layer\weapon\mine\MineLayerCircularStaticPool::jclinit();

