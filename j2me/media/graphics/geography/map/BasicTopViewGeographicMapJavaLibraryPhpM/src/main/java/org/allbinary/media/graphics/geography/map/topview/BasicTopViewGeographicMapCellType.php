<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\topview;

class BasicTopViewGeographicMapCellType extends \java\lang\Object_ {
    public $logUtil = null;
    public $name = null;
    public $cost = 0;
    public $types = null;
    public static $jci_BasicTopViewGeographicMapCellType = false;

    public static function jclinit() {
        if (self::$jci_BasicTopViewGeographicMapCellType) {
            return;
        }
        self::$jci_BasicTopViewGeographicMapCellType = true;
    }

    public function initFields_BasicTopViewGeographicMapCellType() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function createType_3($name, $type, $cost) {
        $types = (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(1);
        \JA::add_1($types, $type);
        return (new \org\allbinary\media\graphics\geography\map\topview\BasicTopViewGeographicMapCellType())->jinit_BasicTopViewGeographicMapCellType_3($name, $types, $cost);
    }
    public function jinit_BasicTopViewGeographicMapCellType_3($name, $types, $cost) {
        $this->jinit_Object_0();
        $this->initFields_BasicTopViewGeographicMapCellType();
        $size = \JA::size_0($types);
        $typeArray = \JR::newArray($size, 0);
        $typeAsInteger = null;
        $type = 0;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $typeAsInteger = (\JA::get_1($types, $index));
            $type = \JN::intValue_0($typeAsInteger);
            if ((\org\allbinary\media\graphics\geography\map\GeographicMapCellTypeFactory::getInstance_0()->getGeographicMapCellTypeArray_0()[$type] === null)) {
                (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType())->jinit_RaceTrackGeographicMapCellType_4($name, $type, $cost, 0);
            } else {
            }
            $typeArray[$index] = $type;
        }
        $this->name = $name;
        $this->cost = $cost;
        $this->types = $typeArray;
        return $this;
    }
    public function isType_1($type) {
        return $this->hasType_1($type->getType_0());
    }
    public function hasType_1($type) {
        $size = \count($this->types);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            if (($this->types[$index] == $type)) {
                return true;
            }
        }
        return false;
    }
    public function getTypes_0() {
        return $this->types;
    }
    public function toString_0() {
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $size = \count($this->types);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $stringMaker->appendint_1($this->types[$index])->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COMMA);
        }
        return $stringMaker->toString_0();
    }
}

\org\allbinary\media\graphics\geography\map\topview\BasicTopViewGeographicMapCellType::jclinit();

