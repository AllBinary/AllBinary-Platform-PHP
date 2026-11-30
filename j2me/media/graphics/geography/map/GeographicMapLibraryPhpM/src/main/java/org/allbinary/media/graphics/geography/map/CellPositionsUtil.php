<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class CellPositionsUtil extends \java\lang\Object_ {
    public $reusableSingleThreadedSurroundingList = null;
    public $surroundArray = null;
    public static $jci_CellPositionsUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CellPositionsUtil) {
            return;
        }
        self::$jci_CellPositionsUtil = true;
        self::$instance = (new \org\allbinary\media\graphics\geography\map\CellPositionsUtil())->jinit_CellPositionsUtil_0();
    }

    public function initFields_CellPositionsUtil() {
        $this->reusableSingleThreadedSurroundingList = (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(8);
        $this->surroundArray = \JR::arr([\JR::arr([-1, -1]), \JR::arr([0, -1]), \JR::arr([1, -1]), \JR::arr([-1, 1]), \JR::arr([0, 1]), \JR::arr([1, 1]), \JR::arr([1, 0]), \JR::arr([-1, 0])]);
        return $this;
    }

    public function jinit_CellPositionsUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_CellPositionsUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getAll_5($geographicMapInterface, $topRightGeographicMapCellPosition, $columns, $rows, $reusableList) {
        $reusableList->clear_0();
        $geographicMapCellPositionFactory = $geographicMapInterface->getGeographicMapCellPositionFactory_0();
        $lastColumn = \JR::i32($topRightGeographicMapCellPosition->getColumn_0() + $columns);
        $lastRow = \JR::i32($topRightGeographicMapCellPosition->getRow_0() + $rows);
        if ((((($columns > 1) && ($lastColumn > $geographicMapInterface->getAllBinaryTiledLayer_0()->getColumns_0()))) || ((($rows > 1) && ($lastRow > $geographicMapInterface->getAllBinaryTiledLayer_0()->getRows_0()))))) {
            return $reusableList;
        }
        $rowIndex = 0;
        for (; ($rowIndex < $rows); $rowIndex = \JR::i32($rowIndex + 1)) {
            $columnIndex = 0;
            for (; ($columnIndex < $columns); $columnIndex = \JR::i32($columnIndex + 1)) {
                $geographicMapCellPosition = $geographicMapCellPositionFactory->getAt_2(\JR::i32($topRightGeographicMapCellPosition->getColumn_0() + $columnIndex), \JR::i32($topRightGeographicMapCellPosition->getRow_0() + $rowIndex));
                $reusableList->add_1($geographicMapCellPosition);
            }
        }
        return $reusableList;
    }
    public function getAllSurrounding_3($geographicMapInterface, $occupyList, $reusableList) {
        $reusableList->clear_0();
        $index = \JR::i32($occupyList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $layerGeographicMapCellPosition = $occupyList->get_1($index);
            $surroundingGeographicMapCellPositionList = $this->getAllSurroundingAt_3($geographicMapInterface, $layerGeographicMapCellPosition, $this->reusableSingleThreadedSurroundingList);
            $index2 = \JR::i32($surroundingGeographicMapCellPositionList->size_0() - 1);
            for (; ($index2 >= 0); $index2 = \JR::i32($index2 - 1)) {
                $geographicMapCellPosition = $surroundingGeographicMapCellPositionList->get_1($index2);
                if (((!$reusableList->contains_1($geographicMapCellPosition)) && (!$occupyList->contains_1($geographicMapCellPosition)))) {
                    $reusableList->add_1($geographicMapCellPosition);
                }
            }
        }
        return $reusableList;
    }
    public function getAllSurroundingAt_3($geographicMapInterface, $layerGeographicMapCellPosition, $reusableSurroundingList) {
        $reusableSurroundingList->clear_0();
        $geographicMapCellPositionFactory = $geographicMapInterface->getGeographicMapCellPositionFactory_0();
        $tiledLayer = $geographicMapInterface->getAllBinaryTiledLayer_0();
        $row = 0;
        $column = 0;
        $index = 0;
        for (; ($index < 8); $index = \JR::i32($index + 1)) {
            $column = \JR::arith('PLUS', $layerGeographicMapCellPosition->getColumn_0(), $this->surroundArray[$index][0]);
            $row = \JR::arith('PLUS', $layerGeographicMapCellPosition->getRow_0(), $this->surroundArray[$index][1]);
            if ($tiledLayer->isOnTileLayer_2($column, $row)) {
                $geographicMapCellPosition = $geographicMapCellPositionFactory->getAt_2($column, $row);
                $reusableSurroundingList->add_1($geographicMapCellPosition);
            }
        }
        return $reusableSurroundingList;
    }
}

\org\allbinary\media\graphics\geography\map\CellPositionsUtil::jclinit();

