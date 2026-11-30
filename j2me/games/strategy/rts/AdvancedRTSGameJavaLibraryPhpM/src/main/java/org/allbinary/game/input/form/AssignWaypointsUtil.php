<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\form;

class AssignWaypointsUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $WAYPOINT_EVENT = null;
    public static $jci_AssignWaypointsUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AssignWaypointsUtil) {
            return;
        }
        self::$jci_AssignWaypointsUtil = true;
        self::$instance = (new \org\allbinary\game\input\form\AssignWaypointsUtil())->jinit_AssignWaypointsUtil_0();
    }

    public function initFields_AssignWaypointsUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->WAYPOINT_EVENT = (new \org\allbinary\game\layer\RTSLayerEvent())->jinit_RTSLayerEvent_1(\org\allbinary\game\layer\NullPathFindingLayer::$NULL_PATH_FINDING_LAYER);
        return $this;
    }

    public function jinit_AssignWaypointsUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AssignWaypointsUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function set_2($unitLayer, $ownerAdvancedRTSGameLayer) {
        try {
            $list = $ownerAdvancedRTSGameLayer->getWaypointBehavior_0()->getOwnedWaypointList_0();
            $unitWaypointBehavior = $unitLayer->getWaypointBehavior_0();
            $index = \JR::i32($list->size_0() - 1);
            for (; ($index >= 0); $index = \JR::i32($index - 1)) {
                $ownedWaypointLayer = $list->get_1($index);
                $this->WAYPOINT_EVENT->setRtsLayer_1($ownedWaypointLayer);
                $unitWaypointBehavior->onWaypointEvent_1($this->WAYPOINT_EVENT);
            }
            $waypointLayer = \org\allbinary\game\input\form\PrimaryWaypointHelper::getInstance_0()->getWaypointLayer_0();
            if ((!\JR::same($waypointLayer, \org\allbinary\game\layer\NullPathFindingLayer::$NULL_PATH_FINDING_LAYER))) {
                $this->WAYPOINT_EVENT->setRtsLayer_1($waypointLayer);
                $unitWaypointBehavior->onWaypointEvent_1($this->WAYPOINT_EVENT);
            }
        } catch (\Throwable $jxN79031) {
            $jcN79031 = \JR::caught($jxN79031);
            if (($jcN79031 instanceof \java\lang\Exception)) {
                $e = $jcN79031;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'set', $e);
            } else {
                throw $jxN79031;
            }
        }
    }
}

\org\allbinary\game\input\form\AssignWaypointsUtil::jclinit();

