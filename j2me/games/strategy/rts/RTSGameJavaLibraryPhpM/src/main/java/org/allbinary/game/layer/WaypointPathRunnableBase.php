<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class WaypointPathRunnableBase extends \java\lang\Object_ implements \org\allbinary\thread\RunnableInterface, \org\allbinary\thread\PriorityRunnable {
    public $layerDistanceUtil = null;
    public $pathFindingLayer = null;
    public $targetPathFindingLayer = null;
    public $priorityP = 0;
    public $runningP = false;
    public static $jci_WaypointPathRunnableBase = false;

    public static function jclinit() {
        if (self::$jci_WaypointPathRunnableBase) {
            return;
        }
        self::$jci_WaypointPathRunnableBase = true;
    }

    public function initFields_WaypointPathRunnableBase() {
        $this->layerDistanceUtil = \org\allbinary\math\LayerDistanceUtil::getInstance_0();
        $this->pathFindingLayer = \org\allbinary\game\layer\NullPathFindingLayer::$NULL_PATH_FINDING_LAYER;
        $this->targetPathFindingLayer = \org\allbinary\game\layer\NullPathFindingLayer::$NULL_PATH_FINDING_LAYER;
        $this->priorityP = \java\lang\Integer::$MAX_VALUE;
        return $this;
    }

    public function jinit_WaypointPathRunnableBase_0() {
        $this->jinit_Object_0();
        $this->initFields_WaypointPathRunnableBase();
        return $this;
    }
    public function isRunning_0() {
        return $this->runningP;
    }
    public function setRunning_1($isRunning) {
        $this->runningP = $isRunning;
    }
    public function setThread_1($thread) {
    }
    public function setTargetLayer_1($waypointLayer) {
        $this->targetPathFindingLayer = $waypointLayer;
        $this->setPriority_0();
    }
    public function setPriority_0() {
        $pathFindingLayer = $this->pathFindingLayer;
        $targetLayer = $this->targetPathFindingLayer;
        if (($targetLayer !== null)) {
            $distance = $this->layerDistanceUtil->getDistance_2($targetLayer, $pathFindingLayer);
            $distanceCategory = \JR::idiv($distance, 70);
            $this->priorityP = $distanceCategory;
        }
    }
    public function getTargetLayer_0() {
        return $this->targetPathFindingLayer;
    }
    public function setUnitLayer_1($unitLayer) {
        $this->pathFindingLayer = $unitLayer;
    }
    public function getPriority_0() {
        return $this->priorityP;
    }
    public function isDone_0() {
        return true;
    }
    public function run_0() {
    }
    public function reset_0() {
    }
}

\org\allbinary\game\layer\WaypointPathRunnableBase::jclinit();

