<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack\drop;

class RaceTrackAdjacentDropLayerFactory extends \java\lang\Object_ {
    public $list = null;
    public $basicArrayListUtil = null;
    public static $jci_RaceTrackAdjacentDropLayerFactory = false;
    public static $DROP_LAYER_FACTORY = null;

    public static function jclinit() {
        if (self::$jci_RaceTrackAdjacentDropLayerFactory) {
            return;
        }
        self::$jci_RaceTrackAdjacentDropLayerFactory = true;
        self::$DROP_LAYER_FACTORY = (new \org\allbinary\media\graphics\geography\map\racetrack\drop\RaceTrackAdjacentDropLayerFactory())->jinit_RaceTrackAdjacentDropLayerFactory_0();
    }

    public function initFields_RaceTrackAdjacentDropLayerFactory() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->basicArrayListUtil = \org\allbinary\util\BasicArrayListUtil::getInstance_0();
        return $this;
    }
    public function jinit_RaceTrackAdjacentDropLayerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RaceTrackAdjacentDropLayerFactory();
        return $this;
    }
    public function clear_0() {
        $this->list->clear_0();
    }
    public static function getInstance_0() {
        return self::$DROP_LAYER_FACTORY;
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

\org\allbinary\media\graphics\geography\map\racetrack\drop\RaceTrackAdjacentDropLayerFactory::jclinit();

