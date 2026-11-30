<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class MultiGeographicMapBehavior extends \java\lang\Object_ {
    public static $jci_MultiGeographicMapBehavior = false;

    public static function jclinit() {
        if (self::$jci_MultiGeographicMapBehavior) {
            return;
        }
        self::$jci_MultiGeographicMapBehavior = true;
    }

    public function initFields_MultiGeographicMapBehavior() {
        return $this;
    }

    public function jinit_MultiGeographicMapBehavior_0() {
        $this->jinit_Object_0();
        $this->initFields_MultiGeographicMapBehavior();
        return $this;
    }
    public function getCellTypeAt_3($geographicMapInterfaceArray, $geographicMapCellTypeArray, $geographicMapCellPosition) {
        $size = \count($geographicMapInterfaceArray);
        $cellType = \org\allbinary\media\graphics\geography\map\GeographicMapCellType::$NULL_GEOGRAPHIC_MAP_CELL_TYPE;
        $index = $size;
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $cellType = $geographicMapInterfaceArray[$index]->getCellTypeAt_1($geographicMapCellPosition);
            $geographicMapCellTypeArray[$index] = $cellType;
        }
        return $geographicMapCellTypeArray;
    }
}

\org\allbinary\media\graphics\geography\map\MultiGeographicMapBehavior::jclinit();

