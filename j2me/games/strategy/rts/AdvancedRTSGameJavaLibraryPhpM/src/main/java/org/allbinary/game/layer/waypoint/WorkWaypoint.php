<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class WorkWaypoint extends \org\allbinary\game\layer\waypoint\Waypoint {
    public static $jci_WorkWaypoint = false;
    public static $ID = null;

    public static function jclinit() {
        if (self::$jci_WorkWaypoint) {
            return;
        }
        self::$jci_WorkWaypoint = true;
        self::$ID = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(25);
    }

    public function initFields_WorkWaypoint() {
        return $this;
    }
    public function jinit_WorkWaypoint_1($ownerLayer) {
        $this->jinit_Waypoint_2($ownerLayer, \org\allbinary\media\audio\WorkSound::getInstance_0());
        $this->initFields_WorkWaypoint();
        return $this;
    }
    public function visit_1_UnitLayer($unitLayer) {
        if ((!\JR::same($unitLayer->getGroupInterface_0()[0], $this->ownerLayer->getGroupInterface_0()[0]))) {
            return;
        }
        $size = $this->getConnectedWaypointList_0()->size_0();
        if (($size > 0)) {
            $occupyList = $this->ownerLayer->getGeographicMapCellPositionArea_0()->getOccupyingGeographicMapCellPositionList_0();
            $outOfResources = true;
            $geologicalGeographicMapCellPosition = null;
            $geologicalResource = null;
            $index = $occupyList->size_0();
            for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
                $geologicalGeographicMapCellPosition = $occupyList->get_1($index);
                $geologicalResource = $geologicalGeographicMapCellPosition->getGeologicalResource_0();
                if (($geologicalResource->getTotal_0() >= 1)) {
                    $outOfResources = false;
                    $maxResourceLoad = $unitLayer->getMaxResourceLoad_0();
                    $geologicalResource->remove_1($maxResourceLoad);
                    $unitLayer->setLoad_1($maxResourceLoad);
                }
            }
            $waypointInfoHudPaintable = $this->ownerLayer->getHudPaintable_0();
            if ((\JR::same($this->ownerLayer, $waypointInfoHudPaintable->getRtsLayer_0()))) {
                $waypointInfoHudPaintable->updateSelectionInfo_0();
            }
            if ((!$outOfResources)) {
                $unitWaypointBehavior = $unitLayer->getWaypointBehavior_0();
                $rtsLayer = null;
                while (($this->getConnectedWaypointList_0()->size_0() > 0)) {
                    $rtsLayer = $this->getConnectedWaypointList_0()->get_1(0);
                    if ($rtsLayer->isDestroyed_0()) {
                        $this->getConnectedWaypointList_0()->remove_1($rtsLayer);
                    } else {
                        $unitWaypointBehavior->insertWaypoint_2(0, $rtsLayer);
                        break;
                    }
                }
            }
        }
    }
    public function getType_0() {
        return 2;
    }
    public function visit_1_PathFindingLayerInterface($a1) {
        return parent::visit_1($a1);
    }
    public function visit_1($a1) {
        if (\JR::isA($a1, 'UnitLayer')) {
            return $this->visit_1_UnitLayer($a1);
        }
        if (\JR::isA($a1, 'PathFindingLayerInterface')) {
            return $this->visit_1_PathFindingLayerInterface($a1);
        }
        return $this->visit_1_UnitLayer($a1);
    }
}

\org\allbinary\game\layer\waypoint\WorkWaypoint::jclinit();

