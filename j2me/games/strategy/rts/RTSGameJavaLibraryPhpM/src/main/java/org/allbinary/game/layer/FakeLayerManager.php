<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class FakeLayerManager extends \org\allbinary\game\layer\AllBinaryGameLayerManager implements \org\allbinary\media\graphics\geography\map\GeographicMapCompositeInterface {
    public $geographicMapInterfaceArray = null;
    public $cachedGeographicMapCellTypes = null;
    public static $jci_FakeLayerManager = false;

    public static function jclinit() {
        if (self::$jci_FakeLayerManager) {
            return;
        }
        self::$jci_FakeLayerManager = true;
    }

    public function initFields_FakeLayerManager() {
        $this->geographicMapInterfaceArray = \org\allbinary\media\graphics\geography\map\BasicGeographicMap::$NULL_BASIC_GEOGRAPHIC_MAP_ARRAY;
        $this->cachedGeographicMapCellTypes = \org\allbinary\media\graphics\geography\map\GeographicMapCellType::$NULL_GEOGRAPHIC_MAP_CELL_TYPE_ARRAY;
        return $this;
    }
    public function jinit_FakeLayerManager_1($gameInfo) {
        $this->jinit_AllBinaryGameLayerManager_3(\org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLACK, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE, $gameInfo);
        $this->initFields_FakeLayerManager();
        return $this;
    }
    public function getGeographicMapInterface_0() {
        return $this->geographicMapInterfaceArray;
    }
    public function setGeographicMapInterface_1($geographicMapInterfaceArray) {
        $this->geographicMapInterfaceArray = $geographicMapInterfaceArray;
        $this->cachedGeographicMapCellTypes = \JR::newArray(\count($this->geographicMapInterfaceArray), null);
    }
    public function geographicMapCellTypeArray_0() {
        return $this->cachedGeographicMapCellTypes;
    }
}

\org\allbinary\game\layer\FakeLayerManager::jclinit();

