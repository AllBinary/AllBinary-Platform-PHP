<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class CachingGeographicMapCellPositionFactory extends \org\allbinary\media\graphics\geography\map\BasicGeographicMapCellPositionFactory {
    public static $jci_CachingGeographicMapCellPositionFactory = false;

    public static function jclinit() {
        if (self::$jci_CachingGeographicMapCellPositionFactory) {
            return;
        }
        self::$jci_CachingGeographicMapCellPositionFactory = true;
    }

    public function initFields_CachingGeographicMapCellPositionFactory() {
        return $this;
    }
    public function jinit_CachingGeographicMapCellPositionFactory_1($geographicMapInterface) {
        $this->jinit_BasicGeographicMapCellPositionFactory_1($geographicMapInterface);
        $this->initFields_CachingGeographicMapCellPositionFactory();
        return $this;
    }
    public function createInstance_4($i_column, $i_row, $width, $height) {
        $hashtable = \org\allbinary\media\graphics\geography\map\GeographicMapCellPositionFactory::getHashtable_0();
        $cellPositionKey = \org\allbinary\graphics\CellPosition::toStringColRow_2($i_column, $i_row);
        $cellPositionCanBeNull = $hashtable->get_1($cellPositionKey);
        if (($cellPositionCanBeNull === null)) {
            $cellPositionCanBeNull = $this->geographicMapCellPositionFactoryInterface->getInstance_7($this->geographicMapInterface, $i_column, $i_row, $this->getColumns_0(), $this->getRows_0(), $width, $height);
            $this->geographicMapCellPositionArray[$i_row][$i_column] = $cellPositionCanBeNull;
            $hashtable->put_2($cellPositionKey, $cellPositionCanBeNull);
        }
        return $cellPositionCanBeNull;
    }
}

\org\allbinary\media\graphics\geography\map\CachingGeographicMapCellPositionFactory::jclinit();

