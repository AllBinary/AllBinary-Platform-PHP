<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack\drop;

class RaceTrackAdjacentDropCellPositionGenerator extends \org\allbinary\media\graphics\geography\map\racetrack\drop\RaceTrackDropCellPositionGenerator {
    public $layerCoveringCellPositionsUtil = null;
    public $groupCommonFactory = null;
    public $surroundingCellPositions = null;
    public $hashtable = null;
    public $geographicMapDirectionUtil = null;
    public static $jci_RaceTrackAdjacentDropCellPositionGenerator = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_RaceTrackAdjacentDropCellPositionGenerator) {
            return;
        }
        self::$jci_RaceTrackAdjacentDropCellPositionGenerator = true;
        self::$SINGLETON = (new \org\allbinary\media\graphics\geography\map\racetrack\drop\RaceTrackAdjacentDropCellPositionGenerator())->jinit_RaceTrackAdjacentDropCellPositionGenerator_0();
    }

    public function initFields_RaceTrackAdjacentDropCellPositionGenerator() {
        $this->layerCoveringCellPositionsUtil = \org\allbinary\game\layer\geographic\map\LayerCoveringCellPositionsUtil::getInstance_0();
        $this->groupCommonFactory = \org\allbinary\game\identification\GroupCommonFactory::getInstance_0();
        $this->surroundingCellPositions = \JR::newArray(4, null);
        $this->hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        $this->geographicMapDirectionUtil = \org\allbinary\media\graphics\geography\map\GeographicMapDirectionUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_RaceTrackAdjacentDropCellPositionGenerator_0() {
        $this->jinit_RaceTrackDropCellPositionGenerator_0();
        $this->initFields_RaceTrackAdjacentDropCellPositionGenerator();
        return $this;
    }
    public function getFirstNonRoadAdjacentCellPosition_2($column, $row) {
        $nonRoadGeographicMapCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
        $geographicMapCellPositionFactory = $this->raceTrackGeographicMap->getGeographicMapCellPositionFactory_0();
        $this->surroundingCellPositions[0] = $geographicMapCellPositionFactory->getAt_2($column, \JR::i32($row - 1));
        $this->surroundingCellPositions[1] = $geographicMapCellPositionFactory->getAt_2($column, \JR::i32($row + 1));
        $this->surroundingCellPositions[2] = $geographicMapCellPositionFactory->getAt_2(\JR::i32($column - 1), $row);
        $this->surroundingCellPositions[3] = $geographicMapCellPositionFactory->getAt_2(\JR::i32($column + 1), $row);
        $baseRaceTrackGeographicMap = $this->raceTrackGeographicMap;
        $raceTrackGeographicMapCellTypeFactory = $baseRaceTrackGeographicMap->getGeographicMapCellTypeFactory_0();
        $geographicMapCellPosition = null;
        $raceTrackGeographicMapCellType = null;
        $index = \count($this->surroundingCellPositions);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $geographicMapCellPosition = $this->surroundingCellPositions[$index];
            $raceTrackGeographicMapCellType = $this->raceTrackGeographicMap->getCellTypeAt_1($geographicMapCellPosition);
            if ((!$raceTrackGeographicMapCellTypeFactory->isPath_1($raceTrackGeographicMapCellType))) {
                $nonRoadGeographicMapCellPosition = $geographicMapCellPosition;
                break;
            }
        }
        return $nonRoadGeographicMapCellPosition;
    }
    public function update_2($allBinaryGameLayerManager, $geographicMapInterface) {
        $this->hashtable->put_2(\org\allbinary\game\layer\AllBinaryGameLayerManager::$ID, $allBinaryGameLayerManager);
        parent::update_2($allBinaryGameLayerManager, $geographicMapInterface);
    }
    public function drop_2($allBinaryLayerManager, $index) {
        $geographicMapCellPosition = $this->list->get_1($index);
        $randomGeographicMapCellPosition = $this->getFirstNonRoadAdjacentCellPosition_2($geographicMapCellPosition->getColumn_0(), $geographicMapCellPosition->getRow_0());
        if (($randomGeographicMapCellPosition === null)) {
            return;
        }
        $dropCellPositionHistory = \org\allbinary\media\graphics\geography\map\drop\DropCellPositionHistory::getInstance_0();
        if ((!$dropCellPositionHistory->isCellPositionWithDrop_1($geographicMapCellPosition))) {
            $direction = $this->geographicMapDirectionUtil->getDirectionFromCellPositionToAdjacentCellPosition_2($randomGeographicMapCellPosition, $geographicMapCellPosition);
            $objectCanBeNull = $this->hashtable->get_1($this->groupCommonFactory->ID);
            if (($objectCanBeNull !== null)) {
            } else {
                $this->hashtable->put_2($this->groupCommonFactory->ID, \org\allbinary\game\identification\BasicGroupFactory::getInstance_0()->NONE_ARRAY);
            }
            $this->hashtable->put_2(\org\allbinary\direction\DirectionFactory::getInstance_0()->NAME, $direction);
            $point = $randomGeographicMapCellPosition->getPoint_0();
            $x = $point->getX_0();
            $y = $point->getY_0();
            $z = $point->getZ_0();
            $layerInterface = \org\allbinary\media\graphics\geography\map\racetrack\drop\RaceTrackAdjacentDropLayerFactory::getInstance_0()->getRandomInstance_0()->getNextInstance_4($this->hashtable, $x, $y, $z);
            $baseRaceTrackGeographicMap = $this->raceTrackGeographicMap;
            $list = $this->layerCoveringCellPositionsUtil->getAll_4($baseRaceTrackGeographicMap, $randomGeographicMapCellPosition, $layerInterface, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
            if ($dropCellPositionHistory->anyCellPositionWithDrop_1($list)) {
                return;
            }
            $geographicMapCellType = null;
            $index2 = $list->size_0();
            for (; (\JR::preInc($index2, -1, 'INT') >= 0); ) {
                $geographicMapCellType = $this->raceTrackGeographicMap->getCellTypeAt_1($list->get_1($index2));
                if ($this->raceTrackGeographicMapCellTypeFactory->isPath_1($geographicMapCellType)) {
                    return;
                }
            }
            $dropCellPositionHistory->addAll_2($list, $layerInterface);
            $allBinaryLayerManager->append_1($layerInterface);
        }
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\drop\RaceTrackAdjacentDropCellPositionGenerator::jclinit();

