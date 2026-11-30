<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class CustomMapGeneratorBase extends \java\lang\Object_ {
    public static $jci_CustomMapGeneratorBase = false;

    public static function jclinit() {
        if (self::$jci_CustomMapGeneratorBase) {
            return;
        }
        self::$jci_CustomMapGeneratorBase = true;
    }

    public function initFields_CustomMapGeneratorBase() {
        return $this;
    }

    public function jinit_CustomMapGeneratorBase_0() {
        $this->jinit_Object_0();
        $this->initFields_CustomMapGeneratorBase();
        return $this;
    }
    public function copyMapIntoCustomMap_0() {
    }
    public function getCustomMapArray_0() {
        return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_INT_ARRAY_ARRAY;
    }
    public function getCustomType_3($column, $row, $currentType) {
        return -1;
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\CustomMapGeneratorBase::jclinit();

