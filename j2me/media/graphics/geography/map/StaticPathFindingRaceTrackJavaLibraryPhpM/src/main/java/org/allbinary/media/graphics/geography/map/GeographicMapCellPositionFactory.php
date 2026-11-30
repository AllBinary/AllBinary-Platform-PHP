<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class GeographicMapCellPositionFactory extends \org\allbinary\media\graphics\geography\map\GeographicMapCellPositionBaseFactory {
    public $logUtil = null;
    public static $jci_GeographicMapCellPositionFactory = false;
    public static $hashtable = null;

    public static function jclinit() {
        if (self::$jci_GeographicMapCellPositionFactory) {
            return;
        }
        self::$jci_GeographicMapCellPositionFactory = true;
        self::$hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
    }

    public function initFields_GeographicMapCellPositionFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_GeographicMapCellPositionFactory_0() {
        $this->jinit_GeographicMapCellPositionBaseFactory_0();
        $this->initFields_GeographicMapCellPositionFactory();
        return $this;
    }
    public function getInstance_1($geographicMapInterface) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $allBinaryTiledLayer = $geographicMapInterface->getAllBinaryTiledLayer_0();
        $geographicMapCellPositionFactoryCanBeNull = self::$hashtable->get_1($allBinaryTiledLayer->getDataId_0());
        if (($geographicMapCellPositionFactoryCanBeNull === null)) {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Creating GeographicMapCellPositionFactory for TileLayer: ')->appendint_1(\JV::intValue_0($allBinaryTiledLayer->getDataId_0()))->toString_0(), $this, $commonStrings->GET_INSTANCE);
            $geographicMapCellPositionFactoryCanBeNull = (new \org\allbinary\media\graphics\geography\map\BasicGeographicMapCellPositionFactory())->jinit_BasicGeographicMapCellPositionFactory_1($geographicMapInterface);
            self::$hashtable->put_2($allBinaryTiledLayer->getDataId_0(), $geographicMapCellPositionFactoryCanBeNull);
            return $geographicMapCellPositionFactoryCanBeNull;
        } else {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Reusing GeographicMapCellPositionFactory for TileLayer: ')->appendint_1(\JV::intValue_0($allBinaryTiledLayer->getDataId_0()))->toString_0(), $this, $commonStrings->GET_INSTANCE);
            return $geographicMapCellPositionFactoryCanBeNull;
        }
    }
    public static function getHashtable_0() {
        return self::$hashtable;
    }
}

\org\allbinary\media\graphics\geography\map\GeographicMapCellPositionFactory::jclinit();

