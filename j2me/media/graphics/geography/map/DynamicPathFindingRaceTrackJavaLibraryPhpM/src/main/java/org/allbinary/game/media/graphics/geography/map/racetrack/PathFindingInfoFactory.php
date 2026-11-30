<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\media\graphics\geography\map\racetrack;

class PathFindingInfoFactory extends \org\allbinary\media\graphics\geography\map\racetrack\BasePathFindingInfoFactory {
    public $MAX_DIRECTIONS = 0;
    public $pathFindingInfo = null;
    public $basicGeographicMapGraph = null;
    public $basicGeographicMapPathFinder = null;
    public $pathFinderGraphVisitorFactoryInterface = null;
    public static $jci_PathFindingInfoFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PathFindingInfoFactory) {
            return;
        }
        self::$jci_PathFindingInfoFactory = true;
    }

    public function initFields_PathFindingInfoFactory() {
        $this->MAX_DIRECTIONS = 4;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public static function initMax_1($max) {
        self::$instance = (new \org\allbinary\game\media\graphics\geography\map\racetrack\PathFindingInfoFactory())->jinit_PathFindingInfoFactory_2((new \org\allbinary\game\media\graphics\geography\map\racetrack\SimplePathFinderGraphVisitorFactory())->jinit_SimplePathFinderGraphVisitorFactory_3(1, 1, \java\lang\Integer::$MAX_VALUE), $max);
    }
    public function jinit_PathFindingInfoFactory_2($pathFinderGraphVisitorFactoryInterface, $max) {
        $this->jinit_BasePathFindingInfoFactory_0();
        $this->initFields_PathFindingInfoFactory();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        \org\allbinary\logic\communication\log\PreLogUtil::put_3('Using Dynamic Path Finding', $this, $commonStrings->GET_INSTANCE);
        $this->basicGeographicMapPathFinder = (new \org\allbinary\media\graphics\geography\pathfinding\BasicGeographicMapPathFinder())->jinit_BasicGeographicMapPathFinder_1($max);
        $this->pathFindingInfo = (new \org\allbinary\media\graphics\geography\pathfinding\PathFindingInfo())->jinit_PathFindingInfo_3((new \org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoFactory())->jinit_PathFindingNodeCostInfoFactory_1($max), (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(1), (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(1));
        $this->basicGeographicMapGraph = (new \org\allbinary\media\graphics\geography\pathfinding\BasicGeographicMapGraph())->jinit_BasicGeographicMapGraph_1($this->pathFindingInfo->getPathFindingNodeCostInfoFactoryInterface_0());
        $this->pathFinderGraphVisitorFactoryInterface = $pathFinderGraphVisitorFactoryInterface;
        return $this;
    }
    public function getInstancePathFindingInfo_2($geographicMapInterface, $mapArray) {
        $pathFindingInfo = (new \org\allbinary\media\graphics\geography\pathfinding\PathFindingInfo())->jinit_PathFindingInfo_3($this->pathFindingInfo->getPathFindingNodeCostInfoFactoryInterface_0(), (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(1), (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(1));
        \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackRoadsGeographicMapCellHistoryFactory::getInstance_0()->init_0();
        $this->init_3($geographicMapInterface, $pathFindingInfo, $mapArray);
        $this->basicGeographicMapPathFinder->init_3($geographicMapInterface, $this->basicGeographicMapGraph, $this->pathFinderGraphVisitorFactoryInterface->getInstance_1($geographicMapInterface));
        $pathFindingInfo->setPathFinder_1($this->basicGeographicMapPathFinder);
        return $pathFindingInfo;
    }
    public function init_3($geographicMapInterface, $pathFindingInfo, $mapArray) {
        parent::init_3($geographicMapInterface, $pathFindingInfo, $mapArray);
        $this->buildPathFindingNodes_3($geographicMapInterface, $pathFindingInfo, $mapArray);
    }
    public function buildPathFindingNodesForCellPosition_4($geographicMapInterface, $pathFindingInfo, $mapArray, $cellPosition) {
        $geographicMapCellPositionFactory = $geographicMapInterface->getGeographicMapCellPositionFactory_0();
        $cellTypeId = $mapArray[$cellPosition->getRow_0()][$cellPosition->getColumn_0()];
        $geographicMapCellType = \org\allbinary\media\graphics\geography\map\GeographicMapCellTypeFactory::getInstance_0()->get_1($geographicMapInterface->getCellTypeFromMapCellTypeInt_1($cellTypeId));
        $raceTrackGeographicMapCellType = $geographicMapCellType;
        $allBinaryTiledLayer = $geographicMapInterface->getAllBinaryTiledLayer_0();
        $pathFindingNodeCostInfoFactoryInterface = $pathFindingInfo->getPathFindingNodeCostInfoFactoryInterface_0();
        $basicGeographicMapUtil = \org\allbinary\media\graphics\geography\map\BasicGeographicMapUtil::getInstance_0();
        $row = 0;
        $column = 0;
        $goingToGeographicMapCellPosition = null;
        $costFromStart = 0;
        $costToEnd = 0;
        $index = 0;
        for (; ($index < $this->MAX_DIRECTIONS); $index = \JR::i32($index + 1)) {
            $row = $basicGeographicMapUtil->getBorderingRow_2($index, $cellPosition);
            $column = $basicGeographicMapUtil->getBorderingColumn_2($index, $cellPosition);
            if ((((($row < $allBinaryTiledLayer->getRows_0()) && ($column < $allBinaryTiledLayer->getColumns_0())) && ($row >= 0)) && ($column >= 0))) {
                $goingToGeographicMapCellPosition = $geographicMapCellPositionFactory->getAt_2($column, $row);
                $costFromStart = $raceTrackGeographicMapCellType->getTravelCost_0();
                $costToEnd = $costFromStart;
                $pathFindingNodeCostInfoFactoryInterface->create_5($geographicMapInterface, $goingToGeographicMapCellPosition, $cellPosition, $costFromStart, $costToEnd);
            }
        }
    }
    public function buildPathFindingNodes_3($geographicMapInterface, $pathFindingInfo, $mapArray) {
        $geographicMapCellPositionFactory = $geographicMapInterface->getGeographicMapCellPositionFactory_0();
        $allBinaryTiledLayer = $geographicMapInterface->getAllBinaryTiledLayer_0();
        $totalColumns = $allBinaryTiledLayer->getColumns_0();
        $totalRows = $allBinaryTiledLayer->getRows_0();
        $column = 0;
        for (; ($column < $totalColumns); $column = \JR::i32($column + 1)) {
            $row = 0;
            for (; ($row < $totalRows); $row = \JR::i32($row + 1)) {
                $this->buildPathFindingNodesForCellPosition_4($geographicMapInterface, $pathFindingInfo, $mapArray, $geographicMapCellPositionFactory->getAt_2($column, $row));
            }
        }
    }
}

\org\allbinary\game\media\graphics\geography\map\racetrack\PathFindingInfoFactory::jclinit();

