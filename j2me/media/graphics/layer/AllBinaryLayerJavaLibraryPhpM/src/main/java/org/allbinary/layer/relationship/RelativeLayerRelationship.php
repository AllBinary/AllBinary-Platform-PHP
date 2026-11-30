<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer\relationship;

class RelativeLayerRelationship extends \org\allbinary\graphics\RelativeRelationship {
    public $layer = null;
    public static $jci_RelativeLayerRelationship = false;

    public static function jclinit() {
        if (self::$jci_RelativeLayerRelationship) {
            return;
        }
        self::$jci_RelativeLayerRelationship = true;
    }

    public function initFields_RelativeLayerRelationship() {
        $this->layer = \org\allbinary\layer\AllBinaryLayer::$NULL_ALLBINARY_LAYER;
        return $this;
    }
    public function jinit_RelativeLayerRelationship_3($layer, $point, $typesAllowedList) {
        $this->jinit_RelativeRelationship_2($point, $typesAllowedList);
        $this->initFields_RelativeLayerRelationship();
        $this->layer = $layer;
        return $this;
    }
    public function getX_0() {
        return \JR::arith('PLUS', $this->layer->getXP_0(), parent::getX_0());
    }
    public function getY_0() {
        return \JR::arith('PLUS', $this->layer->getYP_0(), parent::getY_0());
    }
    public function getZ_0() {
        return \JR::arith('PLUS', $this->layer->getZP_0(), parent::getZ_0());
    }
}

\org\allbinary\layer\relationship\RelativeLayerRelationship::jclinit();

