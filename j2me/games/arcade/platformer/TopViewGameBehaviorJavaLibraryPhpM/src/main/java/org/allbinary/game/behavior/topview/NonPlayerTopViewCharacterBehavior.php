<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\behavior\topview;

class NonPlayerTopViewCharacterBehavior extends \org\allbinary\game\behavior\topview\TopViewCharacterBehavior {
    public $geographicMapBehavior = null;
    public $CLIFF = null;
    public static $jci_NonPlayerTopViewCharacterBehavior = false;

    public static function jclinit() {
        if (self::$jci_NonPlayerTopViewCharacterBehavior) {
            return;
        }
        self::$jci_NonPlayerTopViewCharacterBehavior = true;
    }

    public function initFields_NonPlayerTopViewCharacterBehavior() {
        $this->geographicMapBehavior = (new \org\allbinary\media\graphics\geography\map\MultiGeographicMapBehavior())->jinit_MultiGeographicMapBehavior_0();
        $this->CLIFF = (new \org\allbinary\game\terrain\BasicTerrainInfo())->jinit_BasicTerrainInfo_1(\org\allbinary\math\AngleFactory::getInstance_0()->DOWN);
        return $this;
    }

    public function jinit_NonPlayerTopViewCharacterBehavior_0() {
        $this->jinit_TopViewCharacterBehavior_0();
        $this->initFields_NonPlayerTopViewCharacterBehavior();
        return $this;
    }
    public function terrainEvent_7($layer, $direction, $x, $y, $geographicMapInterfaceArray, $geographicMapCellTypeArray, $geographicMapCellPosition) {
        $maxColumns = $geographicMapInterfaceArray[0]->getAllBinaryTiledLayer_0()->getColumns_0();
        if ((($geographicMapCellPosition->getColumn_0() > 0) && ($geographicMapCellPosition->getColumn_0() < $maxColumns))) {
            $nextTerrainGeographicMapCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
            $geographicMapCellPositionFactory = $geographicMapInterfaceArray[0]->getGeographicMapCellPositionFactory_0();
            if ((\JR::same($direction, \org\allbinary\direction\DirectionFactory::getInstance_0()->LEFT))) {
                $nextTerrainGeographicMapCellPosition = $geographicMapCellPositionFactory->getAt_2(\JR::i32($geographicMapCellPosition->getColumn_0() - 1), $geographicMapCellPosition->getRow_0());
            } else if ((\JR::same($direction, \org\allbinary\direction\DirectionFactory::getInstance_0()->RIGHT))) {
                $nextTerrainGeographicMapCellPosition = $geographicMapCellPositionFactory->getAt_2(\JR::i32($geographicMapCellPosition->getColumn_0() + 1), $geographicMapCellPosition->getRow_0());
            }
            $this->geographicMapBehavior->getCellTypeAt_3($geographicMapInterfaceArray, $geographicMapCellTypeArray, $nextTerrainGeographicMapCellPosition);
            $hasSolidBlock = $this->hasSolidBlock_2($geographicMapInterfaceArray, $geographicMapCellTypeArray);
            if ((!$hasSolidBlock)) {
                $terrainEvent = \org\allbinary\game\terrain\TerrainEventCircularStaticPool::getInstance_0()->getNext_1($this->CLIFF);
                \org\allbinary\game\terrain\TerrainEventHandler::getInstance_1($layer)->fireEvent_1($terrainEvent);
            }
        }
    }
    public function terrainMove_4($layer, $geographicMapInterfaceArray, $x, $y) {
        $layer->moveDXY_2($x, $y);
    }
}

\org\allbinary\game\behavior\topview\NonPlayerTopViewCharacterBehavior::jclinit();

