<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\geological\resources;

class GeologicalGeographicMapCellPosition extends \org\allbinary\media\graphics\geography\map\GeographicMapCellPosition {
    public $geologicalResource = null;
    public static $jci_GeologicalGeographicMapCellPosition = false;

    public static function jclinit() {
        if (self::$jci_GeologicalGeographicMapCellPosition) {
            return;
        }
        self::$jci_GeologicalGeographicMapCellPosition = true;
    }

    public function initFields_GeologicalGeographicMapCellPosition() {
        return $this;
    }
    public function jinit_GeologicalGeographicMapCellPosition_7($column, $row, $columns, $rows, $width, $height, $geologicalResource) {
        $this->jinit_GeographicMapCellPosition_6($column, $row, $columns, $rows, $width, $height);
        $this->initFields_GeologicalGeographicMapCellPosition();
        $this->geologicalResource = $geologicalResource;
        return $this;
    }
    public function getGeologicalResource_0() {
        return $this->geologicalResource;
    }
}

\org\allbinary\game\layer\geological\resources\GeologicalGeographicMapCellPosition::jclinit();

