<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class GeographicMapCellType extends \java\lang\Object_ {
    public $logUtil = null;
    public $type = 0;
    public static $jci_GeographicMapCellType = false;
    public static $NULL_GEOGRAPHIC_MAP_CELL_TYPE_ARRAY = null;
    public static $NULL_GEOGRAPHIC_MAP_CELL_TYPE = null;

    public static function jclinit() {
        if (self::$jci_GeographicMapCellType) {
            return;
        }
        self::$jci_GeographicMapCellType = true;
        self::$NULL_GEOGRAPHIC_MAP_CELL_TYPE_ARRAY = \JR::newArray(0, null);
        self::$NULL_GEOGRAPHIC_MAP_CELL_TYPE = (new \org\allbinary\media\graphics\geography\map\GeographicMapCellType())->jinit_GeographicMapCellType_2(\java\lang\Integer::$MIN_VALUE, 0);
    }

    public function initFields_GeographicMapCellType() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GeographicMapCellType_2($type, $reset) {
        $this->jinit_Object_0();
        $this->initFields_GeographicMapCellType();
        $this->type = $type;
        if (($type != \java\lang\Integer::$MIN_VALUE)) {
            $geographicMapCellTypeFactory = \org\allbinary\media\graphics\geography\map\GeographicMapCellTypeFactory::getInstance_0();
            $geographicMapCellTypeArray = $geographicMapCellTypeFactory->getGeographicMapCellTypeArray_0();
            if ((($geographicMapCellTypeArray[$type] === null) || ($reset == 1))) {
                $geographicMapCellTypeArray[$type] = $this;
            } else {
                if (($reset != -1)) {
                    throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
                }
            }
        }
        return $this;
    }
    public function getType_0() {
        return $this->type;
    }
    public function toString_0() {
        return \JV::toString_0(\org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1($this->type));
    }
}

\org\allbinary\media\graphics\geography\map\GeographicMapCellType::jclinit();

