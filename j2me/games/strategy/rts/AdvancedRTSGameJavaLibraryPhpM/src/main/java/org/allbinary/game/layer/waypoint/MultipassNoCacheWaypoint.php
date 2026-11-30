<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class MultipassNoCacheWaypoint extends \org\allbinary\game\layer\waypoint\WaypointBase implements \org\allbinary\game\layer\building\event\BuildingEventListenerInterface {
    public $logUtil = null;
    public $ownerLayer = null;
    public static $jci_MultipassNoCacheWaypoint = false;

    public static function jclinit() {
        if (self::$jci_MultipassNoCacheWaypoint) {
            return;
        }
        self::$jci_MultipassNoCacheWaypoint = true;
    }

    public function initFields_MultipassNoCacheWaypoint() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_MultipassNoCacheWaypoint_2($ownerLayer, $sound) {
        $this->jinit_WaypointBase_1($sound);
        $this->initFields_MultipassNoCacheWaypoint();
        $this->ownerLayer = $ownerLayer;
        return $this;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
        parent::setAllBinaryGameLayerManager_1($allBinaryGameLayerManager);
    }
    public function releaseCachedPaths_0() {
    }
    public function getPathFindingInfo_1($geographicMapCellPosition) {
        $startGeographicMapCellPosition = $geographicMapCellPosition;
        $endGeographicMapCellPosition = $this->getEndGeographicMapCellPosition_1($startGeographicMapCellPosition);
        if (($endGeographicMapCellPosition === null)) {
            return \org\allbinary\media\graphics\geography\pathfinding\PathFindingInfo::$NULL_PATH_FINDING_INFO;
        }
        if (($startGeographicMapCellPosition === $endGeographicMapCellPosition)) {
            if ($this->ownerLayer->shouldHandleStartSameAsEnd_0()) {
                return \org\allbinary\media\graphics\geography\pathfinding\PathFindingInfo::$NULL_PATH_FINDING_INFO;
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Start should not be End: ' . \JR::str($endGeographicMapCellPosition))));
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
        return $pathFindingInfo;
    }
    public function getPathsList_3($geographicMapCellPosition, $pathFindingInfo, $multipassState) {
        try {
            if (($pathFindingInfo === null)) {
                $this->logUtil->putF_3(('pathFindingInfo: ' . \JR::str($pathFindingInfo)), $this, 'getPathsList');
                return \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
            }
            $geographicMapCompositeInterface = $this->allBinaryGameLayerManagerP;
            $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
            $list = \org\allbinary\media\graphics\geography\pathfinding\PathGenerator::getInstance_0()->createN_4($geographicMapInterface, $pathFindingInfo, 2, $multipassState);
            if ((($list !== null) && (!\JR::same($list, \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0())))) {
                if (($list->size_0() < 1)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Path may have been cleared by clearing caching'));
                }
                return $list;
            }
            return \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
        } catch (\Throwable $jxN81064) {
            $jcN81064 = \JR::caught($jxN81064);
            if (($jcN81064 instanceof \java\lang\Exception)) {
                $e = $jcN81064;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'getPathsList', $e);
            return \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
            } else {
                throw $jxN81064;
            }
        }
    }
    public function getEndGeographicMapCellPosition_1($startGeographicMapCellPosition) {
        $endList = $this->ownerLayer->getEndGeographicMapCellPositionList_0();
        $endGeographicMapCellPosition = \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getRandom_1($endList);
        if (($startGeographicMapCellPosition === $endGeographicMapCellPosition)) {
            $index = \JR::i32($endList->size_0() - 1);
            for (; ($index >= 0); $index = \JR::i32($index - 1)) {
                $endGeographicMapCellPosition = $endList->get_1($index);
                if (($startGeographicMapCellPosition !== $endGeographicMapCellPosition)) {
                    break;
                }
            }
        }
        return $endGeographicMapCellPosition;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onBuildingEvent_1($event) {
    }
    public function reset_0() {
        $this->getConnectedWaypointList_0()->clear_0();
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

\org\allbinary\game\layer\waypoint\MultipassNoCacheWaypoint::jclinit();

