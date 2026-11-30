<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class CustomMapGenerator extends \org\allbinary\media\graphics\geography\map\racetrack\CustomMapGeneratorBase {
    public $customMapArray = null;
    public $raceTrackGeographicMap = null;
    public $geographicMapCellTypeFactory = null;
    public $dropCellPositionHistory = null;
    public static $jci_CustomMapGenerator = false;

    public static function jclinit() {
        if (self::$jci_CustomMapGenerator) {
            return;
        }
        self::$jci_CustomMapGenerator = true;
    }

    public function initFields_CustomMapGenerator() {
        $this->dropCellPositionHistory = \org\allbinary\media\graphics\geography\map\drop\DropCellPositionHistory::getInstance_0();
        return $this;
    }
    public function jinit_CustomMapGenerator_1($raceTrackGeographicMap) {
        $this->jinit_CustomMapGeneratorBase_0();
        $this->initFields_CustomMapGenerator();
        $this->raceTrackGeographicMap = $raceTrackGeographicMap;
        $this->geographicMapCellTypeFactory = $this->raceTrackGeographicMap->getGeographicMapCellTypeFactory_0();
        $mapArray = $raceTrackGeographicMap->getRaceTrackData_0()->getMapArray_0();
        $size2 = \count($mapArray[0]);
        $this->customMapArray = \JR::newArray2(\count($mapArray), $size2, 0);
        if (((\count($mapArray) != \count($this->customMapArray)) || (\count($mapArray[0]) != \count($this->customMapArray[0])))) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Array Incorrect'));
        }
        return $this;
    }
    public function copyMapIntoCustomMap_0() {
        $mapArray = $this->raceTrackGeographicMap->getRaceTrackData_0()->getMapArray_0();
        $startIndex2 = \JR::i32(\count($mapArray[0]) - 1);
        $index = \JR::i32(\count($mapArray) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $index2 = $startIndex2;
            for (; ($index2 >= 0); $index2 = \JR::i32($index2 - 1)) {
                $this->customMapArray[$index][$index2] = $this->getCustomType_3($index2, $index, $mapArray[$index][$index2]);
            }
        }
    }
    public function getCustomType_3($column, $row, $currentType) {
        $emptyType = $this->geographicMapCellTypeFactory->getEmptyType_0();
        $geographicMapCellPositionFactory = $this->raceTrackGeographicMap->getGeographicMapCellPositionFactory_0();
        $cellPosition = $geographicMapCellPositionFactory->getAt_2($column, $row);
        if ($this->dropCellPositionHistory->isCellPositionWithDrop_1($cellPosition)) {
            $layer = $this->dropCellPositionHistory->getLayerInterface_1($cellPosition);
            if ((\JR::same($layer, \org\allbinary\layer\AllBinaryLayer::$NULL_ALLBINARY_LAYER))) {
                return $emptyType;
            }
            $rtsLayer = $layer;
            if ((!(($rtsLayer->getType_0() == \org\allbinary\game\layer\waypoint\WaypointLayer::getStaticType_0())))) {
                return $emptyType;
            }
        }
        return $currentType;
    }
    public function getCustomMapArray_0() {
        return $this->customMapArray;
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\CustomMapGenerator::jclinit();

