<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack\threed;

class AllBinaryThreedTiledLayerFactory extends \java\lang\Object_ {
    public static $jci_AllBinaryThreedTiledLayerFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AllBinaryThreedTiledLayerFactory) {
            return;
        }
        self::$jci_AllBinaryThreedTiledLayerFactory = true;
        self::$instance = (new \org\allbinary\media\graphics\geography\map\racetrack\threed\AllBinaryThreedTiledLayerFactory())->jinit_AllBinaryThreedTiledLayerFactory_0();
    }

    public function initFields_AllBinaryThreedTiledLayerFactory() {
        return $this;
    }

    public function jinit_AllBinaryThreedTiledLayerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AllBinaryThreedTiledLayerFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getInstance_2($raceTrackInfo, $raceTrackData) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Threed'));
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\threed\AllBinaryThreedTiledLayerFactory::jclinit();

