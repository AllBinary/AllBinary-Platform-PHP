<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class GeographicMapCellPositionAreaBase extends \java\lang\Object_ implements \org\allbinary\game\layer\GeographicMapCellPositionAreaInterface {
    public static $jci_GeographicMapCellPositionAreaBase = false;
    public static $NULL_GEOGRPAHIC_MAP_POSITION_AREA_BASE = null;

    public static function jclinit() {
        if (self::$jci_GeographicMapCellPositionAreaBase) {
            return;
        }
        self::$jci_GeographicMapCellPositionAreaBase = true;
        self::$NULL_GEOGRPAHIC_MAP_POSITION_AREA_BASE = (new \org\allbinary\game\layer\GeographicMapCellPositionAreaBase())->jinit_GeographicMapCellPositionAreaBase_0();
    }

    public function initFields_GeographicMapCellPositionAreaBase() {
        return $this;
    }

    public function jinit_GeographicMapCellPositionAreaBase_0() {
        $this->jinit_Object_0();
        $this->initFields_GeographicMapCellPositionAreaBase();
        return $this;
    }
    public function getNextSurroundingGeographicMapCellPosition_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getOccupyingGeographicMapCellPositionList_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getSurroundingGeographicMapCellPositionList_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function update_1($geographicMapInterface) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\game\layer\GeographicMapCellPositionAreaBase::jclinit();

