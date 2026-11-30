<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\geological\resources;

class GeologicalGeographicMapCellPositionFactory extends \java\lang\Object_ implements \org\allbinary\media\graphics\geography\map\GeographicMapCellPositionFactoryInterface {
    public $resourcePerMapCellType = null;
    public static $jci_GeologicalGeographicMapCellPositionFactory = false;

    public static function jclinit() {
        if (self::$jci_GeologicalGeographicMapCellPositionFactory) {
            return;
        }
        self::$jci_GeologicalGeographicMapCellPositionFactory = true;
    }

    public function initFields_GeologicalGeographicMapCellPositionFactory() {
        return $this;
    }
    public function jinit_GeologicalGeographicMapCellPositionFactory_1($resourcePerMapCellType) {
        $this->jinit_Object_0();
        $this->initFields_GeologicalGeographicMapCellPositionFactory();
        $this->resourcePerMapCellType = $resourcePerMapCellType;
        return $this;
    }
    public function getInstance_7($geographicMapInterface, $i_column, $i_row, $columns, $rows, $width, $height) {
        $tiledLayer = $geographicMapInterface->getAllBinaryTiledLayer_0();
        $resources = \JR::i32($this->resourcePerMapCellType[$tiledLayer->getCell_2($i_column, $i_row)] + \org\allbinary\game\rand\MyRandomFactory::getInstance_0()->getAbsoluteNextInt_1(1000));
        return (new \org\allbinary\game\layer\geological\resources\GeologicalGeographicMapCellPosition())->jinit_GeologicalGeographicMapCellPosition_7($i_column, $i_row, $columns, $rows, $width, $height, (new \org\allbinary\game\layer\geological\resources\GeologicalResource())->jinit_GeologicalResource_1($resources));
    }
}

\org\allbinary\game\layer\geological\resources\GeologicalGeographicMapCellPositionFactory::jclinit();

