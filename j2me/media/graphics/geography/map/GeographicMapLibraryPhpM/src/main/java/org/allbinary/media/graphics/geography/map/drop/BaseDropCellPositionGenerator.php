<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\drop;

class BaseDropCellPositionGenerator extends \java\lang\Object_ implements \org\allbinary\media\graphics\geography\map\drop\DropCellPositionGeneratorInterface {
    public static $jci_BaseDropCellPositionGenerator = false;

    public static function jclinit() {
        if (self::$jci_BaseDropCellPositionGenerator) {
            return;
        }
        self::$jci_BaseDropCellPositionGenerator = true;
    }

    public function initFields_BaseDropCellPositionGenerator() {
        return $this;
    }

    public function jinit_BaseDropCellPositionGenerator_0() {
        $this->jinit_Object_0();
        $this->initFields_BaseDropCellPositionGenerator();
        return $this;
    }
    public function getName_0() {
        return \JR::getClass($this)->getName_0();
    }
    public function update_2($allBinaryGameLayerManager, $geographicMapInterface) {
    }
    public function isDropAllowedAt_1($geographicMapCellPosition) {
        return true;
    }
    public function processTick_1($allBinaryLayerManager) {
    }
}

\org\allbinary\media\graphics\geography\map\drop\BaseDropCellPositionGenerator::jclinit();

