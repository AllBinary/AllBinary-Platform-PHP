<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class RaceTrackData extends \java\lang\Object_ {
    public $tileSetImage = null;
    public $miniTileSetImage = null;
    public $cellWidth = 0;
    public $cellHeight = 0;
    public $miniCellWidth = 0;
    public $miniCellHeight = 0;
    public $mapArray = null;
    public $cellTypeIdToGeographicMapCellTypeArray = null;
    public $NO_OVER_PASSES_ARRAY = null;
    public $overPassGeographicMapCellPositionArray = null;
    public $id = null;
    public static $jci_RaceTrackData = false;

    public static function jclinit() {
        if (self::$jci_RaceTrackData) {
            return;
        }
        self::$jci_RaceTrackData = true;
    }

    public function initFields_RaceTrackData() {
        $this->tileSetImage = \javax\microedition\lcdui\NullImage::$NULL_IMAGE;
        $this->miniTileSetImage = \javax\microedition\lcdui\NullImage::$NULL_IMAGE;
        $this->cellWidth = 0;
        $this->cellHeight = 0;
        $this->miniCellWidth = 0;
        $this->miniCellHeight = 0;
        $this->mapArray = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_INT_ARRAY_ARRAY;
        $this->cellTypeIdToGeographicMapCellTypeArray = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_INT_ARRAY;
        $this->NO_OVER_PASSES_ARRAY = \JR::newArray(0, null);
        $this->overPassGeographicMapCellPositionArray = $this->NO_OVER_PASSES_ARRAY;
        return $this;
    }
    public function jinit_RaceTrackData_7($id, $cellWidth, $cellHeight, $miniCellWidth, $miniCellHeight, $cellTypeIdToGeographicMapCellTypeArray, $mapArray) {
        $this->jinit_Object_0();
        $this->initFields_RaceTrackData();
        $this->id = $id;
        $this->cellWidth = $cellWidth;
        $this->cellHeight = $cellHeight;
        $this->miniCellWidth = $miniCellWidth;
        $this->miniCellHeight = $miniCellHeight;
        $this->mapArray = $mapArray;
        $this->cellTypeIdToGeographicMapCellTypeArray = $cellTypeIdToGeographicMapCellTypeArray;
        return $this;
    }
    public function setMapArray_1($mapArray) {
        $this->mapArray = $mapArray;
    }
    public function getMapArray_0() {
        return $this->mapArray;
    }
    public function setCellTypeIdToGeographicMapCellTypeArray_1($cellTypeIdToGeographicMapCellTypeArray) {
        $this->cellTypeIdToGeographicMapCellTypeArray = $cellTypeIdToGeographicMapCellTypeArray;
    }
    public function getCellTypeIdToGeographicMapCellTypeArray_0() {
        return $this->cellTypeIdToGeographicMapCellTypeArray;
    }
    public function setCellWidth_1($cellWidth) {
        $this->cellWidth = $cellWidth;
    }
    public function getCellWidth_0() {
        return $this->cellWidth;
    }
    public function setCellHeight_1($cellHeight) {
        $this->cellHeight = $cellHeight;
    }
    public function getCellHeight_0() {
        return $this->cellHeight;
    }
    public function getOverPassGeographicMapCellPositionArray_0() {
        return $this->overPassGeographicMapCellPositionArray;
    }
    public function setOverPassGeographicMapCellPositionArray_1($overPassGeographicMapCellPositionArray) {
        $this->overPassGeographicMapCellPositionArray = $overPassGeographicMapCellPositionArray;
    }
    public function getTileSetImage_0() {
        return $this->tileSetImage;
    }
    public function setTileSetImage_1($tileSetImage) {
        $this->tileSetImage = $tileSetImage;
    }
    public function getMiniTileSetImage_0() {
        return $this->miniTileSetImage;
    }
    public function setMiniTileSetImage_1($miniTileSetImage) {
        $this->miniTileSetImage = $miniTileSetImage;
    }
    public function getMiniCellWidth_0() {
        return $this->miniCellWidth;
    }
    public function setMiniCellWidth_1($miniCellWidth) {
        $this->miniCellWidth = $miniCellWidth;
    }
    public function getMiniCellHeight_0() {
        return $this->miniCellHeight;
    }
    public function setMiniCellHeight_1($miniCellHeight) {
        $this->miniCellHeight = $miniCellHeight;
    }
    public function setId_1($id) {
        $this->id = $id;
    }
    public function getId_0() {
        return $this->id;
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\RaceTrackData::jclinit();

