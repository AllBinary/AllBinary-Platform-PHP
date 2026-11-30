<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer\relationship;

class MiddleRelativeLayerRelationship extends \org\allbinary\layer\relationship\RelativeLayerRelationship {
    public static $jci_MiddleRelativeLayerRelationship = false;

    public static function jclinit() {
        if (self::$jci_MiddleRelativeLayerRelationship) {
            return;
        }
        self::$jci_MiddleRelativeLayerRelationship = true;
    }

    public function initFields_MiddleRelativeLayerRelationship() {
        return $this;
    }
    public function jinit_MiddleRelativeLayerRelationship_1($layer) {
        $this->jinit_RelativeLayerRelationship_3($layer, \org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2($layer->getHalfWidth_0(), $layer->getHalfHeight_0()), \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0());
        $this->initFields_MiddleRelativeLayerRelationship();
        return $this;
    }
}

\org\allbinary\layer\relationship\MiddleRelativeLayerRelationship::jclinit();

