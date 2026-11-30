<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class SimpleGeographicMap extends \java\lang\Object_ {
    public $commonStrings = null;
    public $id = null;
    public $name = null;
    public $cellTypeIdToGeographicMapCellType = null;
    public $tiledLayer = null;
    public $foregroundBasicColor = null;
    public $backgroundBasicColor = null;
    public $geographicMapCellTypeFactory = null;
    public static $jci_SimpleGeographicMap = false;

    public static function jclinit() {
        if (self::$jci_SimpleGeographicMap) {
            return;
        }
        self::$jci_SimpleGeographicMap = true;
    }

    public function initFields_SimpleGeographicMap() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->foregroundBasicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->NULL_COLOR;
        $this->backgroundBasicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->NULL_COLOR;
        $this->geographicMapCellTypeFactory = \org\allbinary\media\graphics\geography\map\GeographicMapCellTypeFactory::getInstance_0();
        return $this;
    }
    public function jinit_SimpleGeographicMap_6($id, $name, $cellTypeIdToGeographicMapCellType, $tiledLayer, $foregroundBasicColor, $backgroundBasicColor) {
        $this->jinit_Object_0();
        $this->initFields_SimpleGeographicMap();
        $this->id = $id;
        $this->name = $name;
        $this->cellTypeIdToGeographicMapCellType = $cellTypeIdToGeographicMapCellType;
        $this->tiledLayer = $tiledLayer;
        $this->setBackgroundBasicColor_1($backgroundBasicColor);
        $this->setForegroundBasicColor_1($foregroundBasicColor);
        return $this;
    }
    public function getId_0() {
        return $this->id;
    }
    public function getName_0() {
        return $this->name;
    }
    public function reset_0() {
    }
    public function getAllBinaryTiledLayer_0() {
        return $this->tiledLayer;
    }
    public function getCellTypeAt_1($cellPosition) {
        $i_column = $cellPosition->getColumn_0();
        $i_row = $cellPosition->getRow_0();
        $cellTypeId = $this->tiledLayer->getCell_2($i_column, $i_row);
        if (($cellTypeId < 0)) {
            $cellTypeId = $this->tiledLayer->getAnimatedTile_1($cellTypeId);
        }
        return $this->geographicMapCellTypeFactory->get_1($this->cellTypeIdToGeographicMapCellType[$cellTypeId]);
    }
    public function getCellTypeFromMapCellTypeInt_1($cellTypeId) {
        return $this->cellTypeIdToGeographicMapCellType[$cellTypeId];
    }
    public function getForegroundBasicColor_0() {
        return $this->foregroundBasicColor;
    }
    public function setForegroundBasicColor_1($foregroundBasicColor) {
        $this->foregroundBasicColor = $foregroundBasicColor;
    }
    public function getBackgroundBasicColor_0() {
        return $this->backgroundBasicColor;
    }
    public function setBackgroundBasicColor_1($backgroundBasicColor) {
        $this->backgroundBasicColor = $backgroundBasicColor;
    }
}

\org\allbinary\media\graphics\geography\map\SimpleGeographicMap::jclinit();

