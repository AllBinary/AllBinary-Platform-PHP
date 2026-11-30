<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class CustomMapGeneratorFactory extends \org\allbinary\media\graphics\geography\map\racetrack\CustomMapGeneratorBaseFactory {
    public static $jci_CustomMapGeneratorFactory = false;

    public static function jclinit() {
        if (self::$jci_CustomMapGeneratorFactory) {
            return;
        }
        self::$jci_CustomMapGeneratorFactory = true;
    }

    public function initFields_CustomMapGeneratorFactory() {
        return $this;
    }

    public function jinit_CustomMapGeneratorFactory_0() {
        $this->jinit_CustomMapGeneratorBaseFactory_0();
        $this->initFields_CustomMapGeneratorFactory();
        return $this;
    }
    public function create_1($raceTrackGeographicMap) {
        return (new \org\allbinary\media\graphics\geography\map\racetrack\CustomMapGenerator())->jinit_CustomMapGenerator_1($raceTrackGeographicMap);
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\CustomMapGeneratorFactory::jclinit();

