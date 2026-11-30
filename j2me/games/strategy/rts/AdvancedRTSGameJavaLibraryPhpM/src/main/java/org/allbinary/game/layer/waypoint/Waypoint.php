<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class Waypoint extends \org\allbinary\game\layer\waypoint\WaypointBase implements \org\allbinary\game\layer\building\event\BuildingEventListenerInterface {
    public $logUtil = null;
    public $basicArrayListUtil = null;
    public $ownerLayer = null;
    public $endList = null;
    public $paths = null;
    public static $jci_Waypoint = false;

    public static function jclinit() {
        if (self::$jci_Waypoint) {
            return;
        }
        self::$jci_Waypoint = true;
    }

    public function initFields_Waypoint() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicArrayListUtil = \org\allbinary\util\BasicArrayListUtil::getInstance_0();
        $this->endList = $this->basicArrayListUtil->getImmutableInstance_0();
        $this->paths = $this->basicArrayListUtil->NULL_ARRAY_OF_ARRAY;
        return $this;
    }
    public function jinit_Waypoint_2($ownerLayer, $sound) {
        $this->jinit_WaypointBase_1($sound);
        $this->initFields_Waypoint();
        $this->ownerLayer = $ownerLayer;
        return $this;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
        parent::setAllBinaryGameLayerManager_1($allBinaryGameLayerManager);
        $geographicMapCompositeInterface = $allBinaryGameLayerManager;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        $tiledLayer = $geographicMapInterface->getAllBinaryTiledLayer_0();
        if ((!\JR::same($this->paths, $this->basicArrayListUtil->NULL_ARRAY_OF_ARRAY))) {
            throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
        }
        $this->endList = $this->ownerLayer->getEndGeographicMapCellPositionList_0();
        $this->paths = \JR::newArray2($tiledLayer->getColumns_0(), $tiledLayer->getRows_0(), null);
        $this->clearPaths_0();
    }
    public function releaseCachedPaths_0() {
        $columnIndex = \count($this->paths);
        for (; (\JR::preInc($columnIndex, -1, 'INT') >= 0); ) {
            $rowIndex = \count($this->paths);
            for (; (\JR::preInc($rowIndex, -1, 'INT') >= 0); ) {
                $pathsList = $this->paths[$columnIndex][$rowIndex];
                if ((!\JR::same($pathsList, $this->basicArrayListUtil->getImmutableInstance_0()))) {
                    \org\allbinary\media\graphics\geography\pathfinding\BasicGeographicMapExtractedPathsCacheFactory::getInstance_0()->release_1($pathsList);
                }
            }
        }
    }
    public function getPathsListFromCacheOnly_1($geographicMapCellPosition) {
        return $this->paths[$geographicMapCellPosition->getColumn_0()][$geographicMapCellPosition->getRow_0()];
    }
    public function getPathsListRunnable_1($geographicMapCellPosition) {
        $pathsList = $this->paths[$geographicMapCellPosition->getColumn_0()][$geographicMapCellPosition->getRow_0()];
        if ((\JR::same($pathsList, $this->basicArrayListUtil->getImmutableInstance_0()))) {
            $pathsList = $this->createPaths_1($geographicMapCellPosition);
            $this->paths[$geographicMapCellPosition->getColumn_0()][$geographicMapCellPosition->getRow_0()] = $pathsList;
        }
        return $pathsList;
    }
    public function getEndGeographicMapCellPosition_1($startGeographicMapCellPosition) {
        $endGeographicMapCellPosition = $this->basicArrayListUtil->getRandom_1($this->endList);
        if (($startGeographicMapCellPosition === $endGeographicMapCellPosition)) {
            $index = \JR::i32($this->endList->size_0() - 1);
            for (; ($index >= 0); $index = \JR::i32($index - 1)) {
                $endGeographicMapCellPosition = $this->endList->get_1($index);
                if (($startGeographicMapCellPosition !== $endGeographicMapCellPosition)) {
                    break;
                }
            }
        }
        return $endGeographicMapCellPosition;
    }
    public function createPaths_1($startGeographicMapCellPosition) {
        if (($this->endList->size_0() == 0)) {
            return $this->basicArrayListUtil->getImmutableInstance_0();
        }
        $endGeographicMapCellPosition = $this->getEndGeographicMapCellPosition_1($startGeographicMapCellPosition);
        if (($endGeographicMapCellPosition === null)) {
            return $this->basicArrayListUtil->getImmutableInstance_0();
        }
        if (($startGeographicMapCellPosition === $endGeographicMapCellPosition)) {
            if ($this->ownerLayer->shouldHandleStartSameAsEnd_0()) {
                return $this->basicArrayListUtil->getImmutableInstance_0();
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Start should not be End: ' . ($this->endList->size_0()))));
            }
        }
        $geographicMapCompositeInterface = $this->allBinaryGameLayerManagerP;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        $raceTrackGeographicMap = $geographicMapInterface;
        $raceTrackGeographicMapCellTypeFactory = $raceTrackGeographicMap->getGeographicMapCellTypeFactory_0();
        $customMapGenerator = $raceTrackGeographicMap->getCustomMapGenerator_0();
        $customMapGenerator->copyMapIntoCustomMap_0();
        $customMapArray = $customMapGenerator->getCustomMapArray_0();
        $customMapArray[$startGeographicMapCellPosition->getRow_0()][$startGeographicMapCellPosition->getColumn_0()] = $raceTrackGeographicMapCellTypeFactory->getStartType_0();
        $customMapArray[$endGeographicMapCellPosition->getRow_0()][$endGeographicMapCellPosition->getColumn_0()] = $raceTrackGeographicMapCellTypeFactory->getEndType_0();
        $pathFindingInfo = \org\allbinary\game\media\graphics\geography\map\racetrack\PathFindingInfoFactory::getInstance_0()->getInstancePathFindingInfo_2($raceTrackGeographicMap, $customMapArray);
        $list = \org\allbinary\media\graphics\geography\pathfinding\PathGenerator::getInstance_0()->getInstanceNoCache_3($geographicMapInterface, $pathFindingInfo, 2);
        if (($list->size_0() < 1)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Path may have been cleared by clearing caching'));
        }
        return $list;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onBuildingEvent_1($event) {
        $this->clearPaths_0();
    }
    public function clearPaths_0() {
        $columnIndex = \count($this->paths);
        for (; (\JR::preInc($columnIndex, -1, 'INT') >= 0); ) {
            $rowIndex = \count($this->paths);
            for (; (\JR::preInc($rowIndex, -1, 'INT') >= 0); ) {
                $this->paths[$columnIndex][$rowIndex] = $this->basicArrayListUtil->getImmutableInstance_0();
            }
        }
    }
    public function reset_0() {
        $this->getConnectedWaypointList_0()->clear_0();
        $this->releaseCachedPaths_0();
    }
    public function visit_1($unitLayer) {
        if ((!\JR::same($unitLayer->getGroupInterface_0()[0], $this->ownerLayer->getGroupInterface_0()[0]))) {
            return;
        }
        $size = $this->getConnectedWaypointList_0()->size_0();
        if (($size > 0)) {
            $unitWaypointBehavior = $unitLayer->getWaypointBehavior_0();
            while (($this->getConnectedWaypointList_0()->size_0() > 0)) {
                $rtsLayer = $this->getConnectedWaypointList_0()->get_1(0);
                if ($rtsLayer->isDestroyed_0()) {
                    $this->getConnectedWaypointList_0()->remove_1($rtsLayer);
                } else {
                    $unitLayer->handleCost_1($this->ownerLayer);
                    $unitWaypointBehavior->insertWaypoint_2(0, $rtsLayer);
                    break;
                }
            }
        }
    }
}

\org\allbinary\game\layer\waypoint\Waypoint::jclinit();

