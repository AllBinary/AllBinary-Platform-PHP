<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class SimpleGeographicMapCellPositionFactory extends \java\lang\Object_ implements \org\allbinary\media\graphics\geography\map\GeographicMapCellPositionFactoryInterface {
    public static $jci_SimpleGeographicMapCellPositionFactory = false;
    public static $NULL_GEOGRAPHIC_MAP_CELL_POSITION = null;

    public static function jclinit() {
        if (self::$jci_SimpleGeographicMapCellPositionFactory) {
            return;
        }
        self::$jci_SimpleGeographicMapCellPositionFactory = true;
        self::$NULL_GEOGRAPHIC_MAP_CELL_POSITION = (new \org\allbinary\media\graphics\geography\map\GeographicMapCellPosition())->jinit_GeographicMapCellPosition_6(-1, -1, -1, -1, -1, -1);
    }

    public function initFields_SimpleGeographicMapCellPositionFactory() {
        return $this;
    }

    public function jinit_SimpleGeographicMapCellPositionFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SimpleGeographicMapCellPositionFactory();
        return $this;
    }
    public function getInstance_7($geographicMapInterface, $i_column, $i_row, $columns, $rows, $width, $height) {
        return (new \org\allbinary\media\graphics\geography\map\GeographicMapCellPosition())->jinit_GeographicMapCellPosition_6($i_column, $i_row, $columns, $rows, $width, $height);
    }
}

\org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::jclinit();

