<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class RaceTrackGeographicMap extends \org\allbinary\media\graphics\geography\map\racetrack\BaseRaceTrackGeographicMap {
    public $customMapGenerator = null;
    public static $jci_RaceTrackGeographicMap = false;

    public static function jclinit() {
        if (self::$jci_RaceTrackGeographicMap) {
            return;
        }
        self::$jci_RaceTrackGeographicMap = true;
    }

    public function initFields_RaceTrackGeographicMap() {
        return $this;
    }
    public function jinit_RaceTrackGeographicMap_7($raceTrackInfo, $raceTrackData, $tiledLayerFactoryInterface, $geographicMapCellPositionFactoryInterface, $geographicMapCellPositionBaseFactory, $geographicMapCellTypeFactory, $customMapGeneratorBaseFactory) {
        $this->jinit_BaseRaceTrackGeographicMap_7($raceTrackInfo, $raceTrackData, $tiledLayerFactoryInterface->getInstance_2($raceTrackInfo, $raceTrackData), (new \org\allbinary\media\graphics\geography\map\racetrack\BasicGeographicMapFactory())->jinit_BasicGeographicMapFactory_0()->getInstance_5($raceTrackInfo, $raceTrackData, $tiledLayerFactoryInterface, $geographicMapCellPositionFactoryInterface, $geographicMapCellTypeFactory), $geographicMapCellPositionFactoryInterface, $geographicMapCellPositionBaseFactory, $geographicMapCellTypeFactory);
        $this->initFields_RaceTrackGeographicMap();
        $this->customMapGenerator = $customMapGeneratorBaseFactory->create_1($this);
        return $this;
    }
    public function getCustomMapGenerator_0() {
        return $this->customMapGenerator;
    }
    public function isValid_1($geographicMapCellPosition) {
        $customMapArray = $this->customMapGenerator->getCustomMapArray_0();
        if (($geographicMapCellPosition->getColumn_0() >= \count($customMapArray[0]))) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Column: ');
            $stringBuffer->appendint_1($geographicMapCellPosition->getColumn_0());
            $stringBuffer->append_1(' not in: ');
            $stringBuffer->appendint_1(\count($customMapArray[0]));
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->IS_VALID);
            if (($geographicMapCellPosition->getColumn_0() == \count($customMapArray[0]))) {
                return true;
            } else {
                return false;
            }
        } else if (($geographicMapCellPosition->getRow_0() > \count($customMapArray))) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Row: ');
            $stringBuffer->appendint_1($geographicMapCellPosition->getRow_0());
            $stringBuffer->append_1(' not in: ');
            $stringBuffer->appendint_1(\count($customMapArray));
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->IS_VALID);
            if (($geographicMapCellPosition->getRow_0() == \count($customMapArray))) {
                return true;
            } else {
                return false;
            }
        }
        return true;
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMap::jclinit();

