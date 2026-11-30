<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\pickup;

class RaceTrackPickupLayerFactory extends \java\lang\Object_ implements \org\allbinary\layer\AllBinaryLayerFactoryInterface {
    public static $jci_RaceTrackPickupLayerFactory = false;

    public static function jclinit() {
        if (self::$jci_RaceTrackPickupLayerFactory) {
            return;
        }
        self::$jci_RaceTrackPickupLayerFactory = true;
    }

    public function initFields_RaceTrackPickupLayerFactory() {
        return $this;
    }

    public function jinit_RaceTrackPickupLayerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RaceTrackPickupLayerFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\game\layer\pickup\RaceTrackPickupLayer())->jinit_RaceTrackPickupLayer_0();
    }
}

\org\allbinary\game\layer\pickup\RaceTrackPickupLayerFactory::jclinit();

