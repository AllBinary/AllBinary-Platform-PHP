<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\geological\resources;

class GeologicalGeographicMapCellPositionFactoryInitVisitor extends \java\lang\Object_ implements \org\allbinary\media\graphics\geography\map\GeographicMapCellPositionFactoryInitVisitorInterface {
    public static $jci_GeologicalGeographicMapCellPositionFactoryInitVisitor = false;

    public static function jclinit() {
        if (self::$jci_GeologicalGeographicMapCellPositionFactoryInitVisitor) {
            return;
        }
        self::$jci_GeologicalGeographicMapCellPositionFactoryInitVisitor = true;
    }

    public function initFields_GeologicalGeographicMapCellPositionFactoryInitVisitor() {
        return $this;
    }

    public function jinit_GeologicalGeographicMapCellPositionFactoryInitVisitor_0() {
        $this->jinit_Object_0();
        $this->initFields_GeologicalGeographicMapCellPositionFactoryInitVisitor();
        return $this;
    }
    public function visit_2($tiledLayer, $cellPosition) {
        $geologicalGeographicMapCellPosition = ($cellPosition);
        $geologicalGeographicMapCellPosition->getGeologicalResource_0()->init_0();
    }
}

\org\allbinary\game\layer\geological\resources\GeologicalGeographicMapCellPositionFactoryInitVisitor::jclinit();

