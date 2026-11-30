<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\pickup;

class CountedPickedUpLayerInterfaceFactoryPool extends \java\lang\Object_ {
    public $list = null;
    public static $jci_CountedPickedUpLayerInterfaceFactoryPool = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_CountedPickedUpLayerInterfaceFactoryPool) {
            return;
        }
        self::$jci_CountedPickedUpLayerInterfaceFactoryPool = true;
        self::$SINGLETON = (new \org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactoryPool())->jinit_CountedPickedUpLayerInterfaceFactoryPool_0();
    }

    public function initFields_CountedPickedUpLayerInterfaceFactoryPool() {
        return $this;
    }
    public function jinit_CountedPickedUpLayerInterfaceFactoryPool_0() {
        $this->jinit_Object_0();
        $this->initFields_CountedPickedUpLayerInterfaceFactoryPool();
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function getList_0() {
        return $this->list;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public static function init_0() {
        self::$SINGLETON = (new \org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactoryPool())->jinit_CountedPickedUpLayerInterfaceFactoryPool_0();
    }
}

\org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactoryPool::jclinit();

