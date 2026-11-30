<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\topview;

class BasicTopViewGeographicMapCellTypeFactory extends \org\allbinary\media\graphics\geography\map\GeographicMapCellTypeFactory {
    public $BLOCK_CELL_TYPE = null;
    public $OFF_MAP_CELL_TYPE = null;
    public $FLOOR_CELL_TYPE = null;
    public $DOOR_CELL_TYPE = null;
    public $STAIRS_UP_CELL_TYPE = null;
    public $STAIRS_DOWN_CELL_TYPE = null;
    public $OTHER_CELL_TYPE = null;
    public $maxTileId = 0;
    public static $jci_BasicTopViewGeographicMapCellTypeFactory = false;

    public static function jclinit() {
        if (self::$jci_BasicTopViewGeographicMapCellTypeFactory) {
            return;
        }
        self::$jci_BasicTopViewGeographicMapCellTypeFactory = true;
    }

    public function initFields_BasicTopViewGeographicMapCellTypeFactory() {
        return $this;
    }
    public function jinit_BasicTopViewGeographicMapCellTypeFactory_2($tileTypeToTileIdsMap, $maxTileId) {
        $this->jinit_GeographicMapCellTypeFactory_0();
        $this->initFields_BasicTopViewGeographicMapCellTypeFactory();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->logUtil->putF_3($commonStrings->START, $this, $commonStrings->CONSTRUCTOR);
        $this->maxTileId = $maxTileId;
        $basicTopViewGeographicMapStrings = \org\allbinary\media\graphics\geography\map\topview\BasicTopViewGeographicMapStrings::getInstance_0();
        $geographicMapCellTypeFactory = \org\allbinary\media\graphics\geography\map\GeographicMapCellTypeFactory::getInstance_0();
        $geographicMapCellTypeArray = $geographicMapCellTypeFactory->getGeographicMapCellTypeArray_0();
        $type = 0;
        if (($geographicMapCellTypeArray[$type] === null)) {
            (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType())->jinit_RaceTrackGeographicMapCellType_4(\org\allbinary\string\CommonStrings::getInstance_0()->UNKNOWN, $type, 999, 0);
        } else {
        }
        $BLOCK_CELL_TYPE = \org\allbinary\media\graphics\geography\map\topview\BasicTopViewGeographicMapCellType::createType_3($basicTopViewGeographicMapStrings->DEFAULT, 1, 1);
        $OFF_MAP_CELL_TYPE = $BLOCK_CELL_TYPE;
        $FLOOR_CELL_TYPE = $BLOCK_CELL_TYPE;
        $DOOR_CELL_TYPE = $BLOCK_CELL_TYPE;
        $STAIRS_UP_CELL_TYPE = $BLOCK_CELL_TYPE;
        $STAIRS_DOWN_CELL_TYPE = $BLOCK_CELL_TYPE;
        $OTHER_CELL_TYPE = $BLOCK_CELL_TYPE;
        $keyArray = \org\allbinary\util\HashtableUtil::getInstance_0()->getKeysAsArray_1($tileTypeToTileIdsMap);
        $size = \count($keyArray);
        $idsWithTypeList = null;
        $key = null;
        $basicPlatormGeographicMapCellType = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $key = $keyArray[$index];
            $idsWithTypeList = $tileTypeToTileIdsMap->get_1($key);
            if (\JS::equals_1($key, $basicTopViewGeographicMapStrings->WALL)) {
                $basicPlatormGeographicMapCellType = (new \org\allbinary\media\graphics\geography\map\topview\BasicTopViewGeographicMapCellType())->jinit_BasicTopViewGeographicMapCellType_3($basicTopViewGeographicMapStrings->WALL, $idsWithTypeList, 1000);
                $BLOCK_CELL_TYPE = $basicPlatormGeographicMapCellType;
            } else if (\JS::equals_1($key, $basicTopViewGeographicMapStrings->OFF_MAP)) {
                $basicPlatormGeographicMapCellType = (new \org\allbinary\media\graphics\geography\map\topview\BasicTopViewGeographicMapCellType())->jinit_BasicTopViewGeographicMapCellType_3($basicTopViewGeographicMapStrings->OFF_MAP, $idsWithTypeList, 1001);
                $OFF_MAP_CELL_TYPE = $basicPlatormGeographicMapCellType;
            } else if (\JS::equals_1($key, $basicTopViewGeographicMapStrings->FLOOR)) {
                $basicPlatormGeographicMapCellType = (new \org\allbinary\media\graphics\geography\map\topview\BasicTopViewGeographicMapCellType())->jinit_BasicTopViewGeographicMapCellType_3($basicTopViewGeographicMapStrings->FLOOR, $idsWithTypeList, 1);
                $FLOOR_CELL_TYPE = $basicPlatormGeographicMapCellType;
            } else if (\JS::equals_1($key, $basicTopViewGeographicMapStrings->DOOR)) {
                $basicPlatormGeographicMapCellType = (new \org\allbinary\media\graphics\geography\map\topview\BasicTopViewGeographicMapCellType())->jinit_BasicTopViewGeographicMapCellType_3($basicTopViewGeographicMapStrings->DOOR, $idsWithTypeList, 1);
                $DOOR_CELL_TYPE = $basicPlatormGeographicMapCellType;
            } else if (\JS::equals_1($key, $basicTopViewGeographicMapStrings->STAIRS_UP)) {
                $basicPlatormGeographicMapCellType = (new \org\allbinary\media\graphics\geography\map\topview\BasicTopViewGeographicMapCellType())->jinit_BasicTopViewGeographicMapCellType_3($basicTopViewGeographicMapStrings->STAIRS_UP, $idsWithTypeList, 1);
                $STAIRS_UP_CELL_TYPE = $basicPlatormGeographicMapCellType;
            } else if (\JS::equals_1($key, $basicTopViewGeographicMapStrings->STAIRS_DOWN)) {
                $basicPlatormGeographicMapCellType = (new \org\allbinary\media\graphics\geography\map\topview\BasicTopViewGeographicMapCellType())->jinit_BasicTopViewGeographicMapCellType_3($basicTopViewGeographicMapStrings->STAIRS_DOWN, $idsWithTypeList, 1);
                $STAIRS_DOWN_CELL_TYPE = $basicPlatormGeographicMapCellType;
            } else if (\JS::equals_1($key, $basicTopViewGeographicMapStrings->OTHER)) {
                $basicPlatormGeographicMapCellType = (new \org\allbinary\media\graphics\geography\map\topview\BasicTopViewGeographicMapCellType())->jinit_BasicTopViewGeographicMapCellType_3($basicTopViewGeographicMapStrings->OTHER, $idsWithTypeList, 1);
                $OTHER_CELL_TYPE = $basicPlatormGeographicMapCellType;
            }
        }
        $this->BLOCK_CELL_TYPE = $BLOCK_CELL_TYPE;
        $this->OFF_MAP_CELL_TYPE = $OFF_MAP_CELL_TYPE;
        $this->FLOOR_CELL_TYPE = $FLOOR_CELL_TYPE;
        $this->DOOR_CELL_TYPE = $DOOR_CELL_TYPE;
        $this->STAIRS_UP_CELL_TYPE = $STAIRS_UP_CELL_TYPE;
        $this->STAIRS_DOWN_CELL_TYPE = $STAIRS_DOWN_CELL_TYPE;
        $this->OTHER_CELL_TYPE = $OTHER_CELL_TYPE;
        $type = \JR::i32($this->maxTileId - 1);
        if (($geographicMapCellTypeArray[$type] === null)) {
            (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType())->jinit_RaceTrackGeographicMapCellType_4($commonStrings->START, $type, 1, 0);
        } else {
        }
        $type = \JR::i32($this->maxTileId - 2);
        if (($geographicMapCellTypeArray[$type] === null)) {
            (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType())->jinit_RaceTrackGeographicMapCellType_4($commonStrings->START, $type, 1, 0);
        } else {
        }
        return $this;
    }
    public function getStartType_0() {
        return \JR::i32($this->maxTileId - 1);
    }
    public function getEndType_0() {
        return \JR::i32($this->maxTileId - 2);
    }
    public function getEmptyType_0() {
        return $this->FLOOR_CELL_TYPE->getTypes_0()[0];
    }
    public function isPath_1($cellType) {
        if ($this->FLOOR_CELL_TYPE->isType_1($cellType)) {
            return true;
        }
        return false;
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('key: WALL/BLOCK_CELL_TYPE: ')->append_1($this->BLOCK_CELL_TYPE->toString_0())->append_1('key: FLOOR_CELL_TYPE: ')->append_1($this->FLOOR_CELL_TYPE->toString_0())->append_1('key: OTHER_CELL_TYPE: ')->append_1($this->OTHER_CELL_TYPE->toString_0())->append_1('key: OFF_MAP_CELL_TYPE: ')->append_1($this->OFF_MAP_CELL_TYPE->toString_0())->append_1('key: DOOR_CELL_TYPE: ')->append_1($this->DOOR_CELL_TYPE->toString_0())->append_1('key: STAIRS_DOWN_CELL_TYPE: ')->append_1($this->STAIRS_DOWN_CELL_TYPE->toString_0())->append_1('key: STAIRS_UP_CELL_TYPE: ')->append_1($this->STAIRS_UP_CELL_TYPE->toString_0())->toString_0();
    }
}

\org\allbinary\media\graphics\geography\map\topview\BasicTopViewGeographicMapCellTypeFactory::jclinit();

