<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\behavior\topview;

class GeographicMapTopViewLayerBehavior extends \org\allbinary\game\behavior\topview\TopViewGameLayerBehavior {
    public static $jci_GeographicMapTopViewLayerBehavior = false;

    public static function jclinit() {
        if (self::$jci_GeographicMapTopViewLayerBehavior) {
            return;
        }
        self::$jci_GeographicMapTopViewLayerBehavior = true;
    }

    public function initFields_GeographicMapTopViewLayerBehavior() {
        return $this;
    }
    public function jinit_GeographicMapTopViewLayerBehavior_1($maxGravityActionIndex) {
        $this->jinit_TopViewGameLayerBehavior_1($maxGravityActionIndex);
        $this->initFields_GeographicMapTopViewLayerBehavior();
        return $this;
    }
    public function getGeographicMapCellPositionIfNotSolidBlockOrOffMapLocation_6($geographicMapInterfaceArray, $geographicMapCellTypeArray, $velocityProperties, $layer, $x, $y) {
        return \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
    }
    public function getGeographicMapCellPositionIfNotSolidBlockOrOffMap_5($geographicMapInterfaceArray, $geographicMapCellTypeArray, $geographicMapCellPosition, $velocityProperties, $layer) {
        return \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
    }
    public function getGeographicMapCellPositionFromListIfNotSolidBlockOrOffMap_5($geographicMapInterfaceArray, $geographicMapCellTypeArray, $geographicMapCellPositionList, $velocityProperties, $layer) {
        return \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
    }
    public function gravity_4($velocityProperties, $geographicMapInterfaceArray, $geographicMapCellTypeArray, $geographicMapCellPosition) {
    }
    public function left_4($geographicMapInterfaceArray, $geographicMapCellTypeArray, $velocityProperties, $layer) {
    }
    public function move_6($geographicMapInterfaceArray, $geographicMapCellTypeArray, $velocityProperties, $layer, $x, $y) {
        return false;
    }
    public function moveAndLand_7($geographicMapInterfaceArray, $geographicMapCellTypeArray, $geographicMapCellPosition, $velocityProperties, $layer, $x, $y) {
    }
    public function right_4($geographicMapInterfaceArray, $geographicMapCellTypeArray, $velocityProperties, $layer) {
    }
    public function hasSolidBlock_2($geographicMapInterfaceArray, $geographicMapCellTypeArray) {
        $size = \count($geographicMapInterfaceArray);
        $basicTopViewGeographicMapCellTypeFactory = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $basicTopViewGeographicMapCellTypeFactory = $geographicMapInterfaceArray[$index]->getGeographicMapCellTypeFactory_0();
            if ($basicTopViewGeographicMapCellTypeFactory->BLOCK_CELL_TYPE->isType_1($geographicMapCellTypeArray[$index])) {
                return true;
            }
        }
        return false;
    }
    public function isOffMap_2($geographicMapInterfaceArray, $geographicMapCellTypeArray) {
        $size = \count($geographicMapInterfaceArray);
        $basicTopViewGeographicMapCellTypeFactory = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $basicTopViewGeographicMapCellTypeFactory = $geographicMapInterfaceArray[$index]->getGeographicMapCellTypeFactory_0();
            if ($basicTopViewGeographicMapCellTypeFactory->OFF_MAP_CELL_TYPE->isType_1($geographicMapCellTypeArray[$index])) {
                return true;
            }
        }
        return false;
    }
}

\org\allbinary\game\behavior\topview\GeographicMapTopViewLayerBehavior::jclinit();

