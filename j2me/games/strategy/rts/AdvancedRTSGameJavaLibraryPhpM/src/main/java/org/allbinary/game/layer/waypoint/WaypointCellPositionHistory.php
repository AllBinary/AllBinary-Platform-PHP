<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class WaypointCellPositionHistory extends \java\lang\Object_ {
    public $positionList = null;
    public $layerList = null;
    public static $jci_WaypointCellPositionHistory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_WaypointCellPositionHistory) {
            return;
        }
        self::$jci_WaypointCellPositionHistory = true;
        self::$SINGLETON = (new \org\allbinary\game\layer\waypoint\WaypointCellPositionHistory())->jinit_WaypointCellPositionHistory_0();
    }

    public function initFields_WaypointCellPositionHistory() {
        $this->positionList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->layerList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_WaypointCellPositionHistory_0() {
        $this->jinit_Object_0();
        $this->initFields_WaypointCellPositionHistory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function add_2($cellPosition, $layerInterface) {
        $this->positionList->add_1($cellPosition);
        $this->layerList->add_1($layerInterface);
    }
    public function addList_2($list, $layerInterface) {
        $index = \JR::i32($list->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $this->add_2($list->get_1($index), $layerInterface);
        }
    }
    public function remove_1($cellPosition) {
        $index = $this->positionList->indexOf_1($cellPosition);
        if (($index >= 0)) {
            $this->positionList->removeAt_1($index);
            $this->layerList->removeAt_1($index);
        }
    }
    public function removeLayer_1($layerInterface) {
        $index = 0;
        while (($index != -1)) {
            $index = $this->layerList->indexOf_1($layerInterface);
            if (($index >= 0)) {
                $this->positionList->removeAt_1($index);
                $this->layerList->removeAt_1($index);
            }
        }
    }
    public function clear_0() {
        $this->positionList->clear_0();
        $this->layerList->clear_0();
    }
    public function isCellPositionWithDrop_1($cellPosition) {
        return $this->positionList->contains_1($cellPosition);
    }
    public function anyCellPositionWithDrop_1($list) {
        $index = \JR::i32($list->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            if ($this->isCellPositionWithDrop_1($list->get_1($index))) {
                return true;
            }
        }
        return false;
    }
    public function getLayerInterface_1($cellPosition) {
        $index = $this->positionList->indexOf_1($cellPosition);
        if (($index >= 0)) {
            return $this->layerList->get_1($index);
        } else {
            return \org\allbinary\layer\AllBinaryLayer::$NULL_ALLBINARY_LAYER;
        }
    }
}

\org\allbinary\game\layer\waypoint\WaypointCellPositionHistory::jclinit();

