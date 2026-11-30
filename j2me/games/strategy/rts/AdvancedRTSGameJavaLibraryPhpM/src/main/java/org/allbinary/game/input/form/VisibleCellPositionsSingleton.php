<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\form;

class VisibleCellPositionsSingleton extends \java\lang\Object_ implements \org\allbinary\game\layer\building\event\BuildingEventListenerInterface, \org\allbinary\layer\event\ScrollMapEventListenerInterface {
    public $stationaryVisibleCellPositions = null;
    public $visibleCellPositions = null;
    public $currentlyVisibleCellPositions = null;
    public $ALL_VISIBLE_TILEDLAYER = null;
    public $simpleTiledLayer = null;
    public $paintSimpleTiledLayer = null;
    public $currentIndex = 0;
    public static $jci_VisibleCellPositionsSingleton = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_VisibleCellPositionsSingleton) {
            return;
        }
        self::$jci_VisibleCellPositionsSingleton = true;
        self::$instance = (new \org\allbinary\game\input\form\VisibleCellPositionsSingleton())->jinit_VisibleCellPositionsSingleton_0();
    }

    public function initFields_VisibleCellPositionsSingleton() {
        $this->stationaryVisibleCellPositions = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_SHORT_ARRAY_ARRAY;
        $this->visibleCellPositions = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_SHORT_ARRAY_ARRAY;
        $this->currentlyVisibleCellPositions = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_SHORT_ARRAY_ARRAY;
        $this->ALL_VISIBLE_TILEDLAYER = (new \javax\microedition\lcdui\game\SimpleTiledLayer())->jinit_SimpleTiledLayer_4(0, 0, 0, 0);
        $this->simpleTiledLayer = $this->ALL_VISIBLE_TILEDLAYER;
        $this->paintSimpleTiledLayer = $this->ALL_VISIBLE_TILEDLAYER;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_VisibleCellPositionsSingleton_0() {
        $this->jinit_Object_0();
        $this->initFields_VisibleCellPositionsSingleton();
        \org\allbinary\game\layer\building\event\LocalPlayerBuildingEventHandler::getInstance_0()->addListenerInterface_1($this);
        \org\allbinary\layer\event\ScrollMapEventHandler::getInstance_0()->addListenerInterface_1($this);
        return $this;
    }
    public function init_1($simpleTiledLayer) {
        $this->paintSimpleTiledLayer = $this->ALL_VISIBLE_TILEDLAYER;
        $this->currentIndex = 0;
        $rows = $simpleTiledLayer->getRows_0();
        $columns = $simpleTiledLayer->getColumns_0();
        $this->stationaryVisibleCellPositions = \JR::newArray2($rows, $columns, 0);
        $this->visibleCellPositions = \JR::newArray2($rows, $columns, 0);
        $this->currentlyVisibleCellPositions = \JR::newArray2($rows, $columns, 0);
        $this->setSimpleTiledLayer_1($simpleTiledLayer);
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onBuildingEvent_1($event) {
        $this->paintSimpleTiledLayer = $this->simpleTiledLayer;
    }
    public function onMoveEvent_1($scrollMapEvent) {
        $this->move_2($scrollMapEvent->getDx_0(), $scrollMapEvent->getDy_0());
    }
    public function addStationaryCellPositions_1($list) {
        $index = \JR::i32($list->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $cellPosition = $list->get_1($index);
            $this->stationaryVisibleCellPositions[$cellPosition->getRow_0()][$cellPosition->getColumn_0()] = ($this->stationaryVisibleCellPositions[$cellPosition->getRow_0()][$cellPosition->getColumn_0()] + 1);
        }
    }
    public function removeStationaryCellPositions_1($list) {
        $index = \JR::i32($list->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $cellPosition = $list->get_1($index);
            $this->stationaryVisibleCellPositions[$cellPosition->getRow_0()][$cellPosition->getColumn_0()] = ($this->stationaryVisibleCellPositions[$cellPosition->getRow_0()][$cellPosition->getColumn_0()] - 1);
        }
    }
    public function update_0() {
        if (($this->currentIndex == 0)) {
            $temp = $this->currentlyVisibleCellPositions;
            $this->currentlyVisibleCellPositions = $this->visibleCellPositions;
            $this->visibleCellPositions = $temp;
            $index = \JR::i32(\count($this->visibleCellPositions) - 1);
            for (; ($index >= 0); $index = \JR::i32($index - 1)) {
                $index2 = \JR::i32(\count($this->visibleCellPositions[0]) - 1);
                for (; ($index2 >= 0); $index2 = \JR::i32($index2 - 1)) {
                    $this->visibleCellPositions[$index][$index2] = $this->stationaryVisibleCellPositions[$index][$index2];
                }
            }
        }
        $this->currentIndex = \JR::i32($this->currentIndex + 1);
        if (($this->currentIndex > 10)) {
            $this->currentIndex = 0;
        }
    }
    public function shouldProcess_0() {
        if (($this->currentIndex == 0)) {
            return true;
        } else {
            return false;
        }
    }
    public function addCellPositions_1($list) {
        $index = \JR::i32($list->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $cellPosition = $list->get_1($index);
            $this->visibleCellPositions[$cellPosition->getRow_0()][$cellPosition->getColumn_0()] = ($this->visibleCellPositions[$cellPosition->getRow_0()][$cellPosition->getColumn_0()] + 1);
        }
    }
    public function isVisible_1($cellPosition) {
        if (($this->visibleCellPositions[$cellPosition->getRow_0()][$cellPosition->getColumn_0()] > 0)) {
            return true;
        } else {
            return false;
        }
    }
    public function move_2($dx, $dy) {
        $this->getSimpleTiledLayer_0()->moveDXY_2($dx, $dy);
    }
    public function paint_1($graphics) {
        $this->paintSimpleTiledLayer->paint_2($graphics, $this->currentlyVisibleCellPositions);
    }
    public function setSimpleTiledLayer_1($simpleTiledLayer) {
        $this->simpleTiledLayer = $simpleTiledLayer;
    }
    public function getSimpleTiledLayer_0() {
        return $this->simpleTiledLayer;
    }
}

\org\allbinary\game\input\form\VisibleCellPositionsSingleton::jclinit();

