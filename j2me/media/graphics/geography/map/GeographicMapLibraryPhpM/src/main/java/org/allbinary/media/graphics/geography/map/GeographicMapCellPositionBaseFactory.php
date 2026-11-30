<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class GeographicMapCellPositionBaseFactory extends \java\lang\Object_ {
    public static $jci_GeographicMapCellPositionBaseFactory = false;

    public static function jclinit() {
        if (self::$jci_GeographicMapCellPositionBaseFactory) {
            return;
        }
        self::$jci_GeographicMapCellPositionBaseFactory = true;
    }

    public function initFields_GeographicMapCellPositionBaseFactory() {
        return $this;
    }

    public function jinit_GeographicMapCellPositionBaseFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GeographicMapCellPositionBaseFactory();
        return $this;
    }
    public function getInstance_1($geographicMapInterface) {
        return (new \org\allbinary\media\graphics\geography\map\BasicGeographicMapCellPositionFactory())->jinit_BasicGeographicMapCellPositionFactory_1($geographicMapInterface);
    }
}

\org\allbinary\media\graphics\geography\map\GeographicMapCellPositionBaseFactory::jclinit();

