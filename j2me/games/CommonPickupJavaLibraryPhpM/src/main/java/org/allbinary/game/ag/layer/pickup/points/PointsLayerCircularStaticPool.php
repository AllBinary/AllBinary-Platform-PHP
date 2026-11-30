<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\pickup\points;

class PointsLayerCircularStaticPool extends \org\allbinary\layer\AllBinaryLayerCircularPool {
    public static $jci_PointsLayerCircularStaticPool = false;

    public static function jclinit() {
        if (self::$jci_PointsLayerCircularStaticPool) {
            return;
        }
        self::$jci_PointsLayerCircularStaticPool = true;
    }

    public function initFields_PointsLayerCircularStaticPool() {
        return $this;
    }
    public function jinit_PointsLayerCircularStaticPool_2($allbinaryLayerFactoryInterface, $total) {
        $this->jinit_AllBinaryLayerCircularPool_0();
        $this->initFields_PointsLayerCircularStaticPool();
        parent::initAllBinaryLayerCircularPool_2($allbinaryLayerFactoryInterface, $total);
        return $this;
    }
    public function visit_1($sourceLayerInterface) {
        $pointsLayer = $this->getNextInstance_0();
        $scoreableInterface = $sourceLayerInterface;
        $pointsLayer->visit_1($scoreableInterface);
    }
}

\org\allbinary\game\ag\layer\pickup\points\PointsLayerCircularStaticPool::jclinit();

