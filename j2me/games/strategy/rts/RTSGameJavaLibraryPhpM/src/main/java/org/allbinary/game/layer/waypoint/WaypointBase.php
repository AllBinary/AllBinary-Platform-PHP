<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class WaypointBase extends \java\lang\Object_ implements \org\allbinary\logic\util\event\EventListenerInterface {
    public $connectedWaypointList = null;
    public $sound = null;
    public $allBinaryGameLayerManagerP = null;
    public static $jci_WaypointBase = false;
    public static $NULL_WAYPOINT_BASE = null;

    public static function jclinit() {
        if (self::$jci_WaypointBase) {
            return;
        }
        self::$jci_WaypointBase = true;
        self::$NULL_WAYPOINT_BASE = (new \org\allbinary\game\layer\waypoint\WaypointBase())->jinit_WaypointBase_1(\org\allbinary\media\audio\NoSound::getInstance_0());
    }

    public function initFields_WaypointBase() {
        $this->connectedWaypointList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->allBinaryGameLayerManagerP = \org\allbinary\game\layer\AllBinaryGameLayerManager::getNullInstance_0();
        return $this;
    }
    public function jinit_WaypointBase_1($sound) {
        $this->jinit_Object_0();
        $this->initFields_WaypointBase();
        $this->sound = $sound;
        return $this;
    }
    public function getSound_0() {
        return $this->sound;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
        $this->allBinaryGameLayerManagerP = $allBinaryGameLayerManager;
    }
    public function getConnectedWaypointList_0() {
        return $this->connectedWaypointList;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function getPathFindingInfo_1($geographicMapCellPosition) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getPathsList_3($geographicMapCellPosition, $pathFindingInfo, $multipassState) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getPathsListRunnable_1($geographicMapCellPosition) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getPathsListFromCacheOnly_1($geographicMapCellPosition) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function visit_1($unitLayer) {
    }
    public function reset_0() {
    }
    public function getType_0() {
        return 0;
    }
}

\org\allbinary\game\layer\waypoint\WaypointBase::jclinit();

