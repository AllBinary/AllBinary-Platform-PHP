<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class AllBinaryTiledLayer extends \org\allbinary\layer\Layer implements \org\allbinary\layer\NamedInterface, \org\allbinary\graphics\paint\PaintableInterface {
    public $cellWidth = 0;
    public $cellHeight = 0;
    public $halfWidth = 0;
    public $halfHeight = 0;
    public $halfCellWidth = 0;
    public $halfCellHeight = 0;
    public $dataId = null;
    public static $jci_AllBinaryTiledLayer = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryTiledLayer) {
            return;
        }
        self::$jci_AllBinaryTiledLayer = true;
    }

    public function initFields_AllBinaryTiledLayer() {
        return $this;
    }
    public function jinit_AllBinaryTiledLayer_5($dataId, $width, $height, $cellWidth, $cellHeight) {
        $this->jinit_Layer_2(0, 0);
        $this->initFields_AllBinaryTiledLayer();
        $this->dataId = $dataId;
        $this->setLayerWidth_1($width);
        $this->setLayerHeight_1($height);
        parent::setPosition_3(0, 0, 0);
        $this->cellWidth = $cellWidth;
        $this->cellHeight = $cellHeight;
        $this->halfWidth = (\JR::shr($this->getWidth_0(), 1));
        $this->halfHeight = (\JR::shr($this->getHeight_0(), 1));
        $this->halfCellWidth = (\JR::shr($cellWidth, 1));
        $this->halfCellHeight = (\JR::shr($cellHeight, 1));
        return $this;
    }
    public function setCells_1($mapTwoDArray) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Start: r: ');
        $stringBuffer->appendint_1(\count($mapTwoDArray));
        $stringBuffer->append_1(' c: ');
        $stringBuffer->appendint_1(\count($mapTwoDArray[0]));
        $stringBuffer->append_1(' rows: ');
        $stringBuffer->appendint_1($this->getRows_0());
        $stringBuffer->append_1(' columns: ');
        $stringBuffer->appendint_1($this->getColumns_0());
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'setCells');
        $rows = $this->getRows_0();
        $columns = $this->getColumns_0();
        $col = 0;
        for (; ($col < $columns); $col = \JR::i32($col + 1)) {
            $row = 0;
            for (; ($row < $rows); $row = \JR::i32($row + 1)) {
                $this->setCell_3($col, $row, $mapTwoDArray[$row][$col]);
            }
        }
    }
    public function updateCells_3($mapTwoDArray, $fromTileId, $toTileId) {
        $rows = $this->getRows_0();
        $columns = $this->getColumns_0();
        $col = 0;
        for (; ($col < $columns); $col = \JR::i32($col + 1)) {
            $row = 0;
            for (; ($row < $rows); $row = \JR::i32($row + 1)) {
                if (($fromTileId == $mapTwoDArray[$row][$col])) {
                    $mapTwoDArray[$row][$col] = $toTileId;
                    $this->setCell_3($col, $row, $mapTwoDArray[$row][$col]);
                }
            }
        }
    }
    public function getName_0() {
        return \JR::getClass($this)->getName_0();
    }
    public function paint_1($graphics) {
    }
    public function paintThreed_1($graphics) {
    }
    public function getX2_0() {
        return \JR::arith('PLUS', $this->x, $this->getWidth_0());
    }
    public function getY2_0() {
        return \JR::arith('PLUS', $this->y, $this->getHeight_0());
    }
    public function getZ2_0() {
        return \JR::d2i((\JR::arith('PLUS', $this->z, $this->getDepth_0())));
    }
    public function getCellWidth_0() {
        return $this->cellWidth;
    }
    public function getCellHeight_0() {
        return $this->cellHeight;
    }
    public function getCell_2($col, $row) {
        return -1;
    }
    public function getColumns_0() {
        return -1;
    }
    public function getRows_0() {
        return -1;
    }
    public function setCell_3($col, $row, $tileIndex) {
    }
    public function getHalfWidth_0() {
        return $this->halfWidth;
    }
    public function getHalfHeight_0() {
        return $this->halfHeight;
    }
    public function getDataId_0() {
        return $this->dataId;
    }
    public function getHalfCellWidth_0() {
        return $this->halfCellWidth;
    }
    public function getHalfCellHeight_0() {
        return $this->halfCellHeight;
    }
    public function isOnTileLayer_2($column, $row) {
        if ((((($this->getColumns_0() > $column) && ($this->getRows_0() > $row)) && ($row >= 0)) && ($column >= 0))) {
            return true;
        } else {
            return false;
        }
    }
    public function getAnimatedTile_1($animationTileIndex) {
        return $animationTileIndex;
    }
}

\org\allbinary\game\layer\AllBinaryTiledLayer::jclinit();

