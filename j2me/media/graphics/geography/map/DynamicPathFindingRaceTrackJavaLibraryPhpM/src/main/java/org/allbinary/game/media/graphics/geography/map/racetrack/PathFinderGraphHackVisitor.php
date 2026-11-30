<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\media\graphics\geography\map\racetrack;

class PathFinderGraphHackVisitor extends \org\allbinary\game\media\graphics\geography\map\racetrack\BasePathFinderGraphVisitor {
    public $logUtil = null;
    public static $jci_PathFinderGraphHackVisitor = false;

    public static function jclinit() {
        if (self::$jci_PathFinderGraphHackVisitor) {
            return;
        }
        self::$jci_PathFinderGraphHackVisitor = true;
    }

    public function initFields_PathFinderGraphHackVisitor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PathFinderGraphHackVisitor_4($geographicMapInterface, $edgeMinimum, $minPathWeight, $maxPathWeight) {
        $this->jinit_BasePathFinderGraphVisitor_4($geographicMapInterface, $edgeMinimum, $minPathWeight, $maxPathWeight);
        $this->initFields_PathFinderGraphHackVisitor();
        return $this;
    }
    public function visit_3_SimpleWeightedGraph_BasicArrayList_BasicArrayList($graph, $startPathFindingNodeList, $endPathFindingNodeList) {
        $this->fixStart_2($graph, $startPathFindingNodeList);
        $this->fixEnd_2($graph, $endPathFindingNodeList);
        $this->fixOverPassEdges_1($graph);
    }
    public function fixStart_2($graph, $startPathFindingNodeList) {
        $geographicMapCellPositionFactory = $this->geographicMapInterface->getGeographicMapCellPositionFactory_0();
        $tiledLayer = $this->geographicMapInterface->getAllBinaryTiledLayer_0();
        $index = \JR::i32($startPathFindingNodeList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $startPathFindingNode = $startPathFindingNodeList->get_1($index);
            $geographicMapCellPosition = $startPathFindingNode->geographicMapCellPosition;
            $column = $geographicMapCellPosition->getColumn_0();
            $row = $geographicMapCellPosition->getRow_0();
            $nextRow = \JR::i32($row + 1);
            if ($tiledLayer->isOnTileLayer_2($column, $nextRow)) {
                $geographicMapCellPositionNeighbor = $geographicMapCellPositionFactory->getAt_2($column, $nextRow);
                $graph->removeEdge_2($geographicMapCellPosition, $geographicMapCellPositionNeighbor);
            }
        }
    }
    public function fixEnd_2($graph, $endPathFindingNodeList) {
        $geographicMapCellPositionFactory = $this->geographicMapInterface->getGeographicMapCellPositionFactory_0();
        $tiledLayer = $this->geographicMapInterface->getAllBinaryTiledLayer_0();
        $index = \JR::i32($endPathFindingNodeList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $endPathFindingNode = $endPathFindingNodeList->get_1($index);
            $geographicMapCellPosition = $endPathFindingNode->geographicMapCellPosition;
            $graph->addVertex_1($geographicMapCellPosition);
            $column = $geographicMapCellPosition->getColumn_0();
            $row = $geographicMapCellPosition->getRow_0();
            $nextRow = \JR::i32($row + 1);
            if ($tiledLayer->isOnTileLayer_2($column, $nextRow)) {
                $geographicMapCellPositionNeighbor = $geographicMapCellPositionFactory->getAt_2($column, $nextRow);
                $graph->addEdge_2($geographicMapCellPosition, $geographicMapCellPositionNeighbor);
            }
        }
    }
    public function fixOverPassEdges_1($graph) {
        $geographicMapCellPositionFactory = $this->geographicMapInterface->getGeographicMapCellPositionFactory_0();
        $raceTrackGeographicMap = $this->geographicMapInterface;
        $CellPositionArray = $raceTrackGeographicMap->getRaceTrackData_0()->getOverPassGeographicMapCellPositionArray_0();
        $index = \JR::i32(\count($CellPositionArray) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $overPassGeographicMapCellPosition = $CellPositionArray[$index];
            $this->logUtil->putF_3(((('Fixing Over Pass: ' . ($overPassGeographicMapCellPosition->getColumn_0())) . ', ') . ($overPassGeographicMapCellPosition->getRow_0())), $this, 'fixOverPassEdges');
            $underPassGeographicMapCellPosition = $geographicMapCellPositionFactory->getAt_2($overPassGeographicMapCellPosition->getColumn_0(), $overPassGeographicMapCellPosition->getRow_0());
            $rightUnderPassGeographicMapCellPosition = $geographicMapCellPositionFactory->getAt_2(\JR::i32($overPassGeographicMapCellPosition->getColumn_0() + 1), $overPassGeographicMapCellPosition->getRow_0());
            $leftUnderPassGeographicMapCellPosition = $geographicMapCellPositionFactory->getAt_2(\JR::i32($overPassGeographicMapCellPosition->getColumn_0() - 1), $overPassGeographicMapCellPosition->getRow_0());
            $graph->removeEdge_2($underPassGeographicMapCellPosition, $rightUnderPassGeographicMapCellPosition);
            $graph->removeEdge_2($underPassGeographicMapCellPosition, $leftUnderPassGeographicMapCellPosition);
            $graph->addVertex_1($overPassGeographicMapCellPosition);
            $graph->addEdge_2($overPassGeographicMapCellPosition, $rightUnderPassGeographicMapCellPosition);
            $graph->addEdge_2($overPassGeographicMapCellPosition, $leftUnderPassGeographicMapCellPosition);
        }
    }
    public function fixPath_3($startPathFindingNodeList, $endPathFindingNodeList, $pathList) {
        $index = \JR::i32($startPathFindingNodeList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $endPathFindingNode = $endPathFindingNodeList->get_1($index);
            $startPathFindingNode = $startPathFindingNodeList->get_1($index);
            if (\org\allbinary\media\graphics\geography\map\BasicGeographicMapUtil::getInstance_0()->isSameCellPosition_2($startPathFindingNode->geographicMapCellPosition, $endPathFindingNode->geographicMapCellPosition)) {
                if ($pathList->remove_1($endPathFindingNode->geographicMapCellPosition)) {
                    $pathList->remove_1($startPathFindingNode->geographicMapCellPosition);
                    $pathList->addAt_2(0, $startPathFindingNode->geographicMapCellPosition);
                }
            }
        }
        $this->removeOverPassEdges_1($pathList);
    }
    public function removeOverPassEdges_1($pathList) {
        $geographicMapCellPositionFactory = $this->geographicMapInterface->getGeographicMapCellPositionFactory_0();
        $raceTrackGeographicMap = $this->geographicMapInterface;
        $CellPositionArray = $raceTrackGeographicMap->getRaceTrackData_0()->getOverPassGeographicMapCellPositionArray_0();
        $index = \JR::i32(\count($CellPositionArray) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $overPassGeographicMapCellPosition = $CellPositionArray[$index];
            $underPassGeographicMapCellPosition = $geographicMapCellPositionFactory->getAt_2($overPassGeographicMapCellPosition->getColumn_0(), $overPassGeographicMapCellPosition->getRow_0());
            $indexOf = $pathList->indexOf_1($overPassGeographicMapCellPosition);
            if (($indexOf != -1)) {
                $pathList->set_2($indexOf, $underPassGeographicMapCellPosition);
            }
        }
    }
    public function isValid_1_GraphPath($graphPath) {
        if (((($graphPath->getEdgeList_0()->size_0() > $this->edgeMinimum) && ($graphPath->getWeight_0() < $this->maxPathWeight)) && ($graphPath->getWeight_0() > $this->minPathWeight))) {
            return true;
        } else {
            return false;
        }
    }
    public function visit_3_Any_BasicArrayList_BasicArrayList($a1, $a2, $a3) {
        return parent::visit_3_Any_BasicArrayList_BasicArrayList($a1, $a2, $a3);
    }
    public function visit_3($a1, $a2, $a3) {
        if (\JR::isA($a1, 'SimpleWeightedGraph') && \JR::isA($a2, 'BasicArrayList') && \JR::isA($a3, 'BasicArrayList')) {
            return $this->visit_3_SimpleWeightedGraph_BasicArrayList_BasicArrayList($a1, $a2, $a3);
        }
        if (\JR::isA($a2, 'BasicArrayList') && \JR::isA($a3, 'BasicArrayList')) {
            return $this->visit_3_Any_BasicArrayList_BasicArrayList($a1, $a2, $a3);
        }
        return $this->visit_3_SimpleWeightedGraph_BasicArrayList_BasicArrayList($a1, $a2, $a3);
    }
    public function isValid_1_Any($a1) {
        return parent::isValid_1_Any($a1);
    }
    public function isValid_1($a1) {
        if (\JR::isA($a1, 'GraphPath')) {
            return $this->isValid_1_GraphPath($a1);
        }
        return $this->isValid_1_Any($a1);
    }
}

\org\allbinary\game\media\graphics\geography\map\racetrack\PathFinderGraphHackVisitor::jclinit();

