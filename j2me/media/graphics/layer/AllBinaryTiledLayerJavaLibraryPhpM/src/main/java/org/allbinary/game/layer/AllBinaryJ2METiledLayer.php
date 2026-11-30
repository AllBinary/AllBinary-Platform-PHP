<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class AllBinaryJ2METiledLayer extends \org\allbinary\game\layer\AllBinaryTiledLayer {
    public $tiledLayerP = null;
    public $debugColor = 0;
    public $font2 = null;
    public static $jci_AllBinaryJ2METiledLayer = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryJ2METiledLayer) {
            return;
        }
        self::$jci_AllBinaryJ2METiledLayer = true;
    }

    public function initFields_AllBinaryJ2METiledLayer() {
        $this->font2 = \javax\microedition\lcdui\Font::getFont_3(\javax\microedition\lcdui\Font::$FACE_SYSTEM, \javax\microedition\lcdui\Font::$STYLE_PLAIN, 4);
        return $this;
    }
    public function jinit_AllBinaryJ2METiledLayer_4($dataId, $tiledLayer, $mapTwoDArray, $debugColor) {
        $this->jinit_AllBinaryTiledLayer_5($dataId, $tiledLayer->getWidth_0(), $tiledLayer->getHeight_0(), $tiledLayer->getCellWidth_0(), $tiledLayer->getCellHeight_0());
        $this->initFields_AllBinaryJ2METiledLayer();
        $this->tiledLayerP = $tiledLayer;
        $this->debugColor = $debugColor;
        $this->setCells_1($mapTwoDArray);
        return $this;
    }
    public function paint_1($graphics) {
        $this->tiledLayerP->paint_1($graphics);
    }
    public function paintDebug_1($graphics) {
        $font = $graphics->getFont_0();
        $graphics->setFont_1($this->font2);
        $graphics->setColor_1($this->debugColor);
        $x = $this->tiledLayerP->getX_0();
        $y = $this->tiledLayerP->getY_0();
        $firstColumn = 0;
        $firstRow = 0;
        $totalColumns = $this->tiledLayerP->getColumns_0();
        $totalRows = $this->tiledLayerP->getRows_0();
        $x0 = $x;
        $tile = 0;
        $tileHeight = $this->tiledLayerP->getCellHeight_0();
        $tileWidth = $this->tiledLayerP->getCellWidth_0();
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $rowIndex = $firstRow;
        for (; ($rowIndex < $totalRows); $rowIndex = \JR::i32($rowIndex + 1), $y = \JR::i32($y + $tileHeight)) {
            $x = $x0;
            $columnIndex = $firstColumn;
            for (; ($columnIndex < $totalColumns); $columnIndex = \JR::i32($columnIndex + 1), $x = \JR::i32($x + $tileWidth)) {
                $tile = $this->tiledLayerP->getCell_2($columnIndex, $rowIndex);
                if (($tile < 0)) {
                    $tile = $this->tiledLayerP->getAnimatedTile_1($tile);
                }
                if (($tile == 0)) {
                    continue;
                }
                $tile = \JR::i32($tile - 1);
                $stringMaker->delete_2(0, $stringMaker->length_0());
                $graphics->drawString_4($stringMaker->appendint_1($columnIndex)->append_1($commonSeps->COMMA)->appendint_1($rowIndex)->append_1($commonSeps->COLON)->appendint_1($tile)->toString_0(), \JR::i32($x + 5), \JR::i32($y + 10), 0);
            }
        }
        $graphics->setFont_1($font);
    }
    public function moveDXY_2($dx, $dy) {
        $this->tiledLayerP->move_2($dx, $dy);
        parent::moveDXY_2(\JR::i32(-$dx), \JR::i32(-$dy));
    }
    public function setPosition_3($x, $y, $z) {
        $this->tiledLayerP->setPosition_2($x, $y);
        parent::setPosition_3(\JR::i32(-$x), \JR::i32(-$y), $z);
    }
    public function getTiledLayer_0() {
        return $this->tiledLayerP;
    }
    public function getCellWidth_0() {
        return $this->tiledLayerP->getCellWidth_0();
    }
    public function getCellHeight_0() {
        return $this->tiledLayerP->getCellHeight_0();
    }
    public function getCell_2($col, $row) {
        return $this->tiledLayerP->getCell_2($col, $row);
    }
    public function getColumns_0() {
        return $this->tiledLayerP->getColumns_0();
    }
    public function getRows_0() {
        return $this->tiledLayerP->getRows_0();
    }
    public function setCell_3($col, $row, $index) {
        $this->tiledLayerP->setCell_3($col, $row, $index);
    }
    public function getAnimatedTile_1($animationTileIndex) {
        return $this->tiledLayerP->getAnimatedTile_1($animationTileIndex);
    }
}

\org\allbinary\game\layer\AllBinaryJ2METiledLayer::jclinit();

