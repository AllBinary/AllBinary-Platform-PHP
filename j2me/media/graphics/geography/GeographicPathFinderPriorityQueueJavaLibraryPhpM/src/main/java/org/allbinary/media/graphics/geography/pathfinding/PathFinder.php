<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\pathfinding;

class PathFinder extends \org\allbinary\media\graphics\geography\pathfinding\GeographicPathFinderBase {
    public $logUtil = null;
    public $basicArrayListUtil = null;
    public $mathUtil = null;
    public $openPriorityQueue = null;
    public $closedSet = null;
    public $geographicMapInterface = null;
    public $costArray = null;
    public static $jci_PathFinder = false;

    public static function jclinit() {
        if (self::$jci_PathFinder) {
            return;
        }
        self::$jci_PathFinder = true;
    }

    public function initFields_PathFinder() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicArrayListUtil = \org\allbinary\util\BasicArrayListUtil::getInstance_0();
        $this->mathUtil = \org\allbinary\logic\math\MathUtil::getInstance_0();
        $this->openPriorityQueue = (new \org\allbinary\util\ABPriorityQueue())->jinit_ABPriorityQueue_0();
        $this->closedSet = (new \org\allbinary\util\ABHashSet())->jinit_ABHashSet_0();
        $this->geographicMapInterface = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
        $this->costArray = \org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCost::$NULL_PATH_FINDING_NODE_COST_ARRAY_ARRAY;
        return $this;
    }

    public function jinit_PathFinder_0() {
        $this->jinit_GeographicPathFinderBase_0();
        $this->initFields_PathFinder();
        return $this;
    }
    public function init_1($geographicMapInterface) {
        $this->geographicMapInterface = $geographicMapInterface;
        $tiledLayer = $geographicMapInterface->getAllBinaryTiledLayer_0();
        $this->costArray = \JR::newArray2($tiledLayer->getColumns_0(), $tiledLayer->getRows_0(), null);
        $basicGeographicMapCellPositionFactory = $geographicMapInterface->getGeographicMapCellPositionFactory_0();
        $node = null;
        $sizeX = \count($this->costArray);
        $sizeY = \count($this->costArray[0]);
        $column = 0;
        for (; ($column < $sizeX); $column = \JR::i32($column + 1)) {
            $row = 0;
            for (; ($row < $sizeY); $row = \JR::i32($row + 1)) {
                $geographicMapCellType = $geographicMapInterface->getCellTypeAt_1($basicGeographicMapCellPositionFactory->getAt_2($column, $row));
                $raceTrackGeographicMapCellType = $geographicMapCellType;
                $node = (new \org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCost())->jinit_PathFindingNodeCost_3(\org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT, $basicGeographicMapCellPositionFactory->getAt_2($column, $row), (new \org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfo())->jinit_PathFindingNodeCostInfo_2($raceTrackGeographicMapCellType->getTravelCost_0(), -1));
                $this->costArray[$column][$row] = $node;
            }
        }
    }
    public function searchTotalPath_3($startPathFindingNodeList, $endPathFindingNodeList, $totalPaths) {
        try {
            return $this->search_2($startPathFindingNodeList->get_1(0), $endPathFindingNodeList->get_1(0));
        } catch (\Throwable $jxN72371) {
            $jcN72371 = \JR::caught($jxN72371);
            if (($jcN72371 instanceof \java\lang\Exception)) {
                $e = $jcN72371;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'search', $e);
            return $this->basicArrayListUtil->getImmutableInstance_0();
            } else {
                throw $jxN72371;
            }
        }
    }
    public function searchTotalPathN_4($startPathFindingNodeList, $endPathFindingNodeList, $totalPaths, $multipassState) {
        if (($multipassState->step == 0)) {
            $multipassState->step = \JR::i32($multipassState->step + 1);
        } else if (($multipassState->step == 1)) {
            $this->searchStart_3($startPathFindingNodeList->get_1(0), $endPathFindingNodeList->get_1(0), $multipassState);
        } else if (($multipassState->step == 2)) {
            return $this->searchN_3($startPathFindingNodeList->get_1(0), $endPathFindingNodeList->get_1(0), $multipassState);
        }
        return $this->basicArrayListUtil->getImmutableInstance_0();
    }
    public function search_2($startPathFindingNode, $endPathFindingNode) {
        $list = $this->findPath_2($startPathFindingNode->geographicMapCellPosition, $endPathFindingNode->geographicMapCellPosition);
        $pathList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $pathList->add_1($list);
        return $pathList;
    }
    public function searchStart_3($startPathFindingNode, $endPathFindingNode, $multipassState) {
        $this->findPathStart_3($startPathFindingNode->geographicMapCellPosition, $endPathFindingNode->geographicMapCellPosition, $multipassState);
    }
    public function searchN_3($startPathFindingNode, $endPathFindingNode, $multipassState) {
        $list = $this->findPathEnd_3($startPathFindingNode->geographicMapCellPosition, $endPathFindingNode->geographicMapCellPosition, $multipassState);
        if (($list === null)) {
            return $this->basicArrayListUtil->getImmutableInstance_0();
        }
        $pathList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $pathList->add_1($list);
        $multipassState->iteration = 0;
        $multipassState->step = 0;
        return $pathList;
    }
    public function findPath_2($start, $target) {
        $this->openPriorityQueue->clear_0();
        $this->closedSet->clear_0();
        $discoveryCalculation = 0;
        $node = null;
        $targetColumn = $target->getColumn_0();
        $targetRow = $target->getRow_0();
        $sizeX = \count($this->costArray);
        $sizeY = \count($this->costArray[0]);
        $column = 0;
        for (; ($column < $sizeX); $column = \JR::i32($column + 1)) {
            $row = 0;
            for (; ($row < $sizeY); $row = \JR::i32($row + 1)) {
                $discoveryCalculation = \JR::ladd($this->mathUtil->abs_1(\JR::i32($column - $targetColumn)), $this->mathUtil->abs_1(\JR::i32($row - $targetRow)));
                $node = $this->costArray[$column][$row];
                $node->pathFindingNodeCostInfoP->totalCostP = 0;
                $node->pathFindingNodeCostInfoP->costToEndP = $discoveryCalculation;
            }
        }
        $startNode = $this->costArray[$start->getColumn_0()][$start->getRow_0()];
        $this->openPriorityQueue->add_1($startNode);
        $geographicMapInterface = $this->geographicMapInterface;
        $basicGeographicMapCellPositionFactory = $geographicMapInterface->getGeographicMapCellPositionFactory_0();
        $allBinaryTiledLayer = $geographicMapInterface->getAllBinaryTiledLayer_0();
        $targetNode = $this->costArray[$target->getColumn_0()][$target->getRow_0()];
        $current = null;
        do {
            $current = $this->openPriorityQueue->poll_0();
            $this->closedSet->add_1($current);
            if ($current->equals_1($targetNode)) {
                return $this->extractPath_2($start, $current);
            }
            $neighbor = null;
            $neighborInfo = null;
            $calculatedCost = 0;
            $column = \JR::i32($current->geographicMapCellPosition->getColumn_0() - 1);
            for (; ($column < \JR::i32($current->geographicMapCellPosition->getColumn_0() + 2)); $column = \JR::i32($column + 1)) {
                $row = \JR::i32($current->geographicMapCellPosition->getRow_0() - 1);
                for (; ($row < \JR::i32($current->geographicMapCellPosition->getRow_0() + 2)); $row = \JR::i32($row + 1)) {
                    if (((((($column > 0) && ($row > 0)) && ($column < $allBinaryTiledLayer->getColumns_0())) && ($row < $allBinaryTiledLayer->getRows_0())) && $geographicMapInterface->isOnMap_1($basicGeographicMapCellPositionFactory->getAt_2($column, $row)))) {
                        $neighbor = $this->costArray[$column][$row];
                        if ($this->closedSet->contains_1($neighbor)) {
                            continue;
                        }
                        $neighborInfo = $neighbor->pathFindingNodeCostInfoP;
                        $calculatedCost = \JR::ladd(\JR::ladd($neighborInfo->costToEndP, $neighborInfo->costFromStartP), $current->pathFindingNodeCostInfoP->totalCostP);
                        if ((($calculatedCost < $neighborInfo->totalCostP) || (!$this->openPriorityQueue->contains_1($neighbor)))) {
                            $neighborInfo->totalCostP = $calculatedCost;
                            $neighbor->parent = $current;
                            if ((!$this->openPriorityQueue->contains_1($neighbor))) {
                                if ($geographicMapInterface->isOfFourDirections_2($current->geographicMapCellPosition, $neighbor->geographicMapCellPosition)) {
                                    $this->openPriorityQueue->add_1($neighbor);
                                }
                            }
                        }
                    }
                }
            }
        } while ((!$this->openPriorityQueue->isEmpty_0()));
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function findPathStart_3($start, $target, $multipassState) {
        $this->openPriorityQueue->clear_0();
        $this->closedSet->clear_0();
        $discoveryCalculation = 0;
        $node = null;
        $targetColumn = $target->getColumn_0();
        $targetRow = $target->getRow_0();
        $sizeX = \count($this->costArray);
        $sizeY = \count($this->costArray[0]);
        $column = 0;
        for (; ($column < $sizeX); $column = \JR::i32($column + 1)) {
            $row = 0;
            for (; ($row < $sizeY); $row = \JR::i32($row + 1)) {
                $discoveryCalculation = \JR::ladd($this->mathUtil->abs_1(\JR::i32($column - $targetColumn)), $this->mathUtil->abs_1(\JR::i32($row - $targetRow)));
                $node = $this->costArray[$column][$row];
                $node->pathFindingNodeCostInfoP->totalCostP = 0;
                $node->pathFindingNodeCostInfoP->costToEndP = $discoveryCalculation;
            }
        }
        $startNode = $this->costArray[$start->getColumn_0()][$start->getRow_0()];
        $this->openPriorityQueue->add_1($startNode);
        $multipassState->step = \JR::i32($multipassState->step + 1);
    }
    public function findPathEnd_3($start, $target, $multipassState) {
        $geographicMapInterface = $this->geographicMapInterface;
        $basicGeographicMapCellPositionFactory = $geographicMapInterface->getGeographicMapCellPositionFactory_0();
        $allBinaryTiledLayer = $geographicMapInterface->getAllBinaryTiledLayer_0();
        $targetNode = $this->costArray[$target->getColumn_0()][$target->getRow_0()];
        $current = null;
        $total = 0;
        do {
            $current = $this->openPriorityQueue->poll_0();
            $this->closedSet->add_1($current);
            if ($current->equals_1($targetNode)) {
                return $this->extractPath_2($start, $current);
            }
            $neighbor = null;
            $neighborInfo = null;
            $calculatedCost = 0;
            $column = \JR::i32($current->geographicMapCellPosition->getColumn_0() - 1);
            for (; ($column < \JR::i32($current->geographicMapCellPosition->getColumn_0() + 2)); $column = \JR::i32($column + 1)) {
                $row = \JR::i32($current->geographicMapCellPosition->getRow_0() - 1);
                for (; ($row < \JR::i32($current->geographicMapCellPosition->getRow_0() + 2)); $row = \JR::i32($row + 1)) {
                    if (((((($column > 0) && ($row > 0)) && ($column < $allBinaryTiledLayer->getColumns_0())) && ($row < $allBinaryTiledLayer->getRows_0())) && $geographicMapInterface->isOnMap_1($basicGeographicMapCellPositionFactory->getAt_2($column, $row)))) {
                        $neighbor = $this->costArray[$column][$row];
                        if ($this->closedSet->contains_1($neighbor)) {
                            continue;
                        }
                        $neighborInfo = $neighbor->pathFindingNodeCostInfoP;
                        $calculatedCost = \JR::ladd(\JR::ladd($neighborInfo->costToEndP, $neighborInfo->costFromStartP), $current->pathFindingNodeCostInfoP->totalCostP);
                        if ((($calculatedCost < $neighborInfo->totalCostP) || (!$this->openPriorityQueue->contains_1($neighbor)))) {
                            $neighborInfo->totalCostP = $calculatedCost;
                            $neighbor->parent = $current;
                            if ((!$this->openPriorityQueue->contains_1($neighbor))) {
                                if ($geographicMapInterface->isOfFourDirections_2($current->geographicMapCellPosition, $neighbor->geographicMapCellPosition)) {
                                    $this->openPriorityQueue->add_1($neighbor);
                                }
                            }
                        }
                    }
                }
            }
            $total = \JR::i32($total + 1);
            if (($total > 10)) {
                return $this->basicArrayListUtil->getImmutableInstance_0();
            }
        } while ((!$this->openPriorityQueue->isEmpty_0()));
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function extractPath_2($start, $current) {
        $path = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        while ((!\JR::same($current->parent, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            $path->add_1($current->geographicMapCellPosition);
            $current = $current->parent;
        }
        $path->add_1($start);
        $this->basicArrayListUtil->reverse_1($path);
        return $path;
    }
}

\org\allbinary\media\graphics\geography\pathfinding\PathFinder::jclinit();

