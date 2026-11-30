<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class BasicGeographicMapUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_BasicGeographicMapUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicGeographicMapUtil) {
            return;
        }
        self::$jci_BasicGeographicMapUtil = true;
        self::$instance = (new \org\allbinary\media\graphics\geography\map\BasicGeographicMapUtil())->jinit_BasicGeographicMapUtil_0();
    }

    public function initFields_BasicGeographicMapUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_BasicGeographicMapUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicGeographicMapUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getBorderingRow_2($direction, $oldGeographicMapCellPosition) {
        $LOCATION_CHANGE = 1;
        switch ($direction) {
                case 0:
                return $oldGeographicMapCellPosition->getRow_0();
                case 1:
                return $oldGeographicMapCellPosition->getRow_0();
                case 2:
                return \JR::i32($oldGeographicMapCellPosition->getRow_0() + $LOCATION_CHANGE);
                case 3:
                return \JR::i32($oldGeographicMapCellPosition->getRow_0() - $LOCATION_CHANGE);
            default:
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Only Four Directions'));
        }
    }
    public function getBorderingColumn_2($direction, $oldGeographicMapCellPosition) {
        $LOCATION_CHANGE = 1;
        switch ($direction) {
                case 0:
                return \JR::i32($oldGeographicMapCellPosition->getColumn_0() - $LOCATION_CHANGE);
                case 1:
                return \JR::i32($oldGeographicMapCellPosition->getColumn_0() + $LOCATION_CHANGE);
                case 2:
                return $oldGeographicMapCellPosition->getColumn_0();
                case 3:
                return $oldGeographicMapCellPosition->getColumn_0();
            default:
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Only Four Directions'));
        }
    }
    public function isSameCellPosition_2($fromGeographicMapCellPosition, $toGeographicMapCellPosition) {
        $fromColumn = $fromGeographicMapCellPosition->getColumn_0();
        $fromRow = $fromGeographicMapCellPosition->getRow_0();
        $goColumn = $toGeographicMapCellPosition->getColumn_0();
        $goRow = $toGeographicMapCellPosition->getRow_0();
        if ((($fromColumn == $goColumn) && ($fromRow == $goRow))) {
            return true;
        } else {
            return false;
        }
    }
    public function createAllBinaryTiledLayerArray_1($geographicMapInterfaceArray) {
        $tiledLayerArray = \JR::newArray(\count($geographicMapInterfaceArray), null);
        return $this->getAllBinaryTiledLayerArray_3($geographicMapInterfaceArray, $tiledLayerArray, 0);
    }
    public function getAllBinaryTiledLayerArray_3($geographicMapInterfaceArray, $tiledLayerArray, $startIndex) {
        $geographicMapInterface = null;
        $size = \count($geographicMapInterfaceArray);
        $count = 0;
        $index = \JR::i32($size + $startIndex);
        for (; (\JR::preInc($index, -1, 'INT') >= $startIndex); ) {
            $geographicMapInterface = $geographicMapInterfaceArray[$index];
            $tiledLayerArray[\JR::postInc($count, +1, 'INT')] = $geographicMapInterface->getAllBinaryTiledLayer_0();
        }
        return $tiledLayerArray;
    }
    public function move_3($geographicMapInterfaceArray, $dx, $dy) {
        $geographicMapInterface = null;
        $size = \count($geographicMapInterfaceArray);
        $index = $size;
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $geographicMapInterface = $geographicMapInterfaceArray[$index];
            $geographicMapInterface->getAllBinaryTiledLayer_0()->moveDXY_2($dx, $dy);
        }
    }
    public function setPosition_3($geographicMapInterfaceArray, $x, $y) {
        $geographicMapInterface = null;
        $size = \count($geographicMapInterfaceArray);
        $index = $size;
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $geographicMapInterface = $geographicMapInterfaceArray[$index];
            $geographicMapInterface->getAllBinaryTiledLayer_0()->setPosition_3($x, $y, $geographicMapInterface->getAllBinaryTiledLayer_0()->getZP_0());
        }
    }
}

\org\allbinary\media\graphics\geography\map\BasicGeographicMapUtil::jclinit();

