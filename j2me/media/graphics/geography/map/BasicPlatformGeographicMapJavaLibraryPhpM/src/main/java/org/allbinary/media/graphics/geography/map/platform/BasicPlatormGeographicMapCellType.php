<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\platform;

class BasicPlatormGeographicMapCellType extends \java\lang\Object_ {
    public $types = null;
    public static $jci_BasicPlatormGeographicMapCellType = false;

    public static function jclinit() {
        if (self::$jci_BasicPlatormGeographicMapCellType) {
            return;
        }
        self::$jci_BasicPlatormGeographicMapCellType = true;
    }

    public function initFields_BasicPlatormGeographicMapCellType() {
        return $this;
    }
    public static function createType_1($type) {
        $types = (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(1);
        \JA::add_1($types, \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1($type));
        $basicPlatormGeographicMapCellType = (new \org\allbinary\media\graphics\geography\map\platform\BasicPlatormGeographicMapCellType())->jinit_BasicPlatormGeographicMapCellType_1($types);
        return $basicPlatormGeographicMapCellType;
    }
    public function jinit_BasicPlatormGeographicMapCellType_1($types) {
        $this->jinit_Object_0();
        $this->initFields_BasicPlatormGeographicMapCellType();
        $size = \JA::size_0($types);
        $typeArray = \JR::newArray($size, 0);
        $typeAsInteger = null;
        $type = 0;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $typeAsInteger = (\JA::get_1($types, $index));
            $type = \JN::intValue_0($typeAsInteger);
            (new \org\allbinary\media\graphics\geography\map\GeographicMapCellType())->jinit_GeographicMapCellType_2($type, 0);
            $typeArray[$index] = $type;
        }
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
}

\org\allbinary\media\graphics\geography\map\platform\BasicPlatormGeographicMapCellType::jclinit();

