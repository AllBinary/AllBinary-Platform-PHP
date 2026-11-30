<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\behavior\topview;

class TopViewCharacterBehavior extends \java\lang\Object_ {
    public static $jci_TopViewCharacterBehavior = false;

    public static function jclinit() {
        if (self::$jci_TopViewCharacterBehavior) {
            return;
        }
        self::$jci_TopViewCharacterBehavior = true;
    }

    public function initFields_TopViewCharacterBehavior() {
        return $this;
    }

    public function jinit_TopViewCharacterBehavior_0() {
        $this->jinit_Object_0();
        $this->initFields_TopViewCharacterBehavior();
        return $this;
    }
    public function terrainEvent_6($layer, $direction, $x, $y, $geographicMapInterfaceArray, $geographicMapCellPosition) {
    }
    public function terrainMove_4($layer, $geographicMapInterfaceArray, $x, $y) {
    }
    public function hasSolidBlock_2($geographicMapInterfaceArray, $geographicMapCellTypeArray) {
        $size = \count($geographicMapInterfaceArray);
        $basicTopViewGeographicMapCellTypeFactory = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $basicTopViewGeographicMapCellTypeFactory = $geographicMapInterfaceArray[$index]->getGeographicMapCellTypeFactory_0();
            if ($basicTopViewGeographicMapCellTypeFactory->BLOCK_CELL_TYPE->isType_1($geographicMapCellTypeArray[$index])) {
                return true;
            }
        }
        return false;
    }
}

\org\allbinary\game\behavior\topview\TopViewCharacterBehavior::jclinit();

