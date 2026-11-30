<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class WaypointPathRunnable extends \org\allbinary\game\layer\WaypointPathRunnableBase {
    public $logUtil = null;
    public static $jci_WaypointPathRunnable = false;

    public static function jclinit() {
        if (self::$jci_WaypointPathRunnable) {
            return;
        }
        self::$jci_WaypointPathRunnable = true;
    }

    public function initFields_WaypointPathRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_WaypointPathRunnable_0() {
        $this->jinit_WaypointPathRunnableBase_0();
        $this->initFields_WaypointPathRunnable();
        return $this;
    }
    public function run_0() {
        try {
            $this->pathFindingLayer->getWaypointRunnableLogHelper_0()->start_1($this->pathFindingLayer);
            $waypointBehavior = $this->pathFindingLayer->getWaypointBehavior_0();
            $geographicMapCellPosition = $this->pathFindingLayer->getCurrentGeographicMapCellPosition_0();
            if (($geographicMapCellPosition === null)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Should never be running here'));
            }
            $waypointBehavior->setWaypointPathsList_1($this->targetPathFindingLayer->getWaypointBehavior_0()->getWaypoint_0()->getPathsListRunnable_1($geographicMapCellPosition));
            $this->pathFindingLayer->getWaypointRunnableLogHelper_0()->end_1($this->pathFindingLayer);
            \java\lang\Thread::sleep_1(\JR::arith('PLUS', 15, (\JR::arith('MULTIPLY', $this->priorityP, 2))));
        } catch (\Throwable $jxN71613) {
            $jcN71613 = \JR::caught($jxN71613);
            if (($jcN71613 instanceof \java\lang\Exception)) {
                $e = $jcN71613;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
            $this->setRunning_1(false);
            } else {
                throw $jxN71613;
            }
        }
    }
    public function isDone_0() {
        return true;
    }
}

\org\allbinary\game\layer\WaypointPathRunnable::jclinit();

