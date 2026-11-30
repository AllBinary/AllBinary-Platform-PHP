<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\pathfinding;

class PathFindingNodeCostInfoFactory extends \org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoFactoryBase {
    public $pathFindingNodeCostInfoAdjacencyList = null;
    public static $jci_PathFindingNodeCostInfoFactory = false;

    public static function jclinit() {
        if (self::$jci_PathFindingNodeCostInfoFactory) {
            return;
        }
        self::$jci_PathFindingNodeCostInfoFactory = true;
    }

    public function initFields_PathFindingNodeCostInfoFactory() {
        return $this;
    }
    public function jinit_PathFindingNodeCostInfoFactory_1($max) {
        $this->jinit_PathFindingNodeCostInfoFactoryBase_0();
        $this->initFields_PathFindingNodeCostInfoFactory();
        $this->pathFindingNodeCostInfoAdjacencyList = \JR::newArray2($max, $max, null);
        return $this;
    }
    public function create_5($geographicMapInterface, $goingToGeographicMapCellPosition, $geographicMapCellPosition, $costFromStart, $costToEnd) {
        $this->getInstance_4($goingToGeographicMapCellPosition, $geographicMapCellPosition, $costFromStart, $costToEnd);
    }
    public function getInstance_4($goingToGeographicMapCellPosition, $geographicMapCellPosition, $costFromStart, $costToEnd) {
        $pathFindingNodeCostInfo = $this->getInstance_2($goingToGeographicMapCellPosition, $geographicMapCellPosition);
        if (($pathFindingNodeCostInfo === null)) {
            $pathFindingNodeCostInfo = (new \org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfo())->jinit_PathFindingNodeCostInfo_2($costFromStart, $costToEnd);
            $pathFindingNodeCostInfo->setCalculatedTotalCost_0();
            $this->pathFindingNodeCostInfoAdjacencyList[$geographicMapCellPosition->getId_0()][$goingToGeographicMapCellPosition->getId_0()] = $pathFindingNodeCostInfo;
        } else {
            $pathFindingNodeCostInfo->setCostFromStart_1($costFromStart);
            $pathFindingNodeCostInfo->setCostToEnd_1($costToEnd);
            $pathFindingNodeCostInfo->setCalculatedTotalCost_0();
        }
        return $pathFindingNodeCostInfo;
    }
    public function getInstance_2($goingToFromGeographicMapCellPosition, $geographicMapCellPosition) {
        return $this->pathFindingNodeCostInfoAdjacencyList[$geographicMapCellPosition->getId_0()][$goingToFromGeographicMapCellPosition->getId_0()];
    }
    public function getTotalCost_3($geographicMapInterface, $comingFromGeographicMapCellPosition, $geographicMapCellPosition) {
        return $this->getInstance_2($comingFromGeographicMapCellPosition, $geographicMapCellPosition)->totalCostP;
    }
}

\org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoFactory::jclinit();

