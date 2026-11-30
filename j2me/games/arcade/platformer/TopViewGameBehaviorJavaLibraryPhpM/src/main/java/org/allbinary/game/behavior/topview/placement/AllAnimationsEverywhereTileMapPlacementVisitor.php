<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\behavior\topview\placement;

class AllAnimationsEverywhereTileMapPlacementVisitor extends \org\allbinary\game\behavior\topview\placement\TileMapPlacementVisitor {
    public static $jci_AllAnimationsEverywhereTileMapPlacementVisitor = false;

    public static function jclinit() {
        if (self::$jci_AllAnimationsEverywhereTileMapPlacementVisitor) {
            return;
        }
        self::$jci_AllAnimationsEverywhereTileMapPlacementVisitor = true;
    }

    public function initFields_AllAnimationsEverywhereTileMapPlacementVisitor() {
        return $this;
    }

    public function jinit_AllAnimationsEverywhereTileMapPlacementVisitor_0() {
        $this->jinit_TileMapPlacementVisitor_0();
        $this->initFields_AllAnimationsEverywhereTileMapPlacementVisitor();
        return $this;
    }
    public function visit_2($lastMap, $mapData) {
        $size = \count($mapData);
        $size2 = \JR::i32(\count($mapData[0]) - 7);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $index2 = 0;
            for (; ($index2 < $size2); $index2 = \JR::i32($index2 + 7)) {
                $mapData[$index][$index2] = 1;
                $mapData[$index][\JR::i32($index2 + 1)] = 17;
                $mapData[$index][\JR::i32($index2 + 2)] = 33;
                $mapData[$index][\JR::i32($index2 + 3)] = 49;
                $mapData[$index][\JR::i32($index2 + 4)] = 65;
                $mapData[$index][\JR::i32($index2 + 5)] = 81;
                $mapData[$index][\JR::i32($index2 + 6)] = 97;
            }
        }
    }
}

\org\allbinary\game\behavior\topview\placement\AllAnimationsEverywhereTileMapPlacementVisitor::jclinit();

