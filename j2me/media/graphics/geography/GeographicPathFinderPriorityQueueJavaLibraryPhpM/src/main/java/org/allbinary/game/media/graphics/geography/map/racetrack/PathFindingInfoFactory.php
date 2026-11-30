<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\media\graphics\geography\map\racetrack;

class PathFindingInfoFactory extends \org\allbinary\media\graphics\geography\map\racetrack\BasePathFindingInfoFactory {
    public $pathFindingInfo = null;
    public $pathFinder = null;
    public static $jci_PathFindingInfoFactory = false;
    public static $instance = null;
    public static $MAX = 32768;

    public static function jclinit() {
        if (self::$jci_PathFindingInfoFactory) {
            return;
        }
        self::$jci_PathFindingInfoFactory = true;
        self::$instance = (new \org\allbinary\game\media\graphics\geography\map\racetrack\PathFindingInfoFactory())->jinit_PathFindingInfoFactory_0();
    }

    public function initFields_PathFindingInfoFactory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public static function initMax_1($max) {
        self::$MAX = $max;
    }
    public function jinit_PathFindingInfoFactory_0() {
        $this->jinit_BasePathFindingInfoFactory_0();
        $this->initFields_PathFindingInfoFactory();
        $this->pathFindingInfo = (new \org\allbinary\media\graphics\geography\pathfinding\PathFindingInfo())->jinit_PathFindingInfo_3((new \org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoFactory())->jinit_PathFindingNodeCostInfoFactory_1(self::$MAX), (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(1), (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(1));
        $this->pathFinder = (new \org\allbinary\media\graphics\geography\pathfinding\PathFinder())->jinit_PathFinder_0();
        return $this;
    }
    public function getInstancePathFindingInfo_2($geographicMapInterface, $mapArray) {
        $pathFindingInfo = (new \org\allbinary\media\graphics\geography\pathfinding\PathFindingInfo())->jinit_PathFindingInfo_3($this->pathFindingInfo->getPathFindingNodeCostInfoFactoryInterface_0(), (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(1), (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(1));
        \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackRoadsGeographicMapCellHistoryFactory::getInstance_0()->init_0();
        $this->init_3($geographicMapInterface, $pathFindingInfo, $mapArray);
        $this->pathFinder->init_1($geographicMapInterface);
        $pathFindingInfo->setPathFinder_1($this->pathFinder);
        return $pathFindingInfo;
    }
    public function init_3($geographicMapInterface, $pathFindingInfo, $mapArray) {
        parent::init_3($geographicMapInterface, $pathFindingInfo, $mapArray);
        $this->buildPathFindingNodes_3($geographicMapInterface, $pathFindingInfo, $mapArray);
    }
    public function buildPathFindingNodesForCellPosition_4($geographicMapInterface, $pathFindingInfo, $mapArray, $cellPosition) {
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

