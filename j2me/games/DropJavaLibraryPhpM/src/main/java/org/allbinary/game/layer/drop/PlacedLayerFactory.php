<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\drop;

class PlacedLayerFactory extends \java\lang\Object_ {
    public $list = null;
    public $basicArrayListUtil = null;
    public static $jci_PlacedLayerFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PlacedLayerFactory) {
            return;
        }
        self::$jci_PlacedLayerFactory = true;
        self::$instance = (new \org\allbinary\game\layer\drop\PlacedLayerFactory())->jinit_PlacedLayerFactory_0();
    }

    public function initFields_PlacedLayerFactory() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->basicArrayListUtil = \org\allbinary\util\BasicArrayListUtil::getInstance_0();
        return $this;
    }
    public function jinit_PlacedLayerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PlacedLayerFactory();
        return $this;
    }
    public function clear_0() {
        $this->list->clear_0();
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getSize_0() {
        return $this->list->size_0();
    }
    public function getRandomInstance_0() {
        return $this->basicArrayListUtil->getRandom_1($this->list);
    }
    public function add_1($layerInterfaceFactoryInterface) {
        $this->list->add_1($layerInterfaceFactoryInterface);
    }
}

\org\allbinary\game\layer\drop\PlacedLayerFactory::jclinit();

