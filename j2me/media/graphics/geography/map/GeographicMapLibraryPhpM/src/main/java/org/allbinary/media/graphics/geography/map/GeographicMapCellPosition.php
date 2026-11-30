<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class GeographicMapCellPosition extends \org\allbinary\graphics\CellPosition {
    public $point = null;
    public $midPoint = null;
    public static $jci_GeographicMapCellPosition = false;

    public static function jclinit() {
        if (self::$jci_GeographicMapCellPosition) {
            return;
        }
        self::$jci_GeographicMapCellPosition = true;
    }

    public function initFields_GeographicMapCellPosition() {
        return $this;
    }
    public function jinit_GeographicMapCellPosition_6($column, $row, $columns, $rows, $width, $height) {
        $this->jinit_CellPosition_4($column, $row, $columns, $rows);
        $this->initFields_GeographicMapCellPosition();
        $x = \JR::i32($this->getColumn_0() * $width);
        $y = \JR::i32($this->getRow_0() * $height);
        $pointFactory = \org\allbinary\graphics\PointFactory::getInstance_0();
        $this->point = $pointFactory->createXY_2($x, $y);
        $this->midPoint = $pointFactory->createXY_2(\JR::i32($x + (\JR::shr($width, 1))), \JR::i32($y + (\JR::shr($height, 1))));
        return $this;
    }
    public function getPoint_0() {
        return $this->point;
    }
    public function getMidPoint_0() {
        return $this->midPoint;
    }
    public function setMidPoint_1($midPoint) {
        $this->midPoint = $midPoint;
    }
}

\org\allbinary\media\graphics\geography\map\GeographicMapCellPosition::jclinit();

