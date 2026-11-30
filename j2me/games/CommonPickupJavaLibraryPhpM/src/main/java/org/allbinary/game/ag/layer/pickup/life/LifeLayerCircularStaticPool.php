<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\pickup\life;

class LifeLayerCircularStaticPool extends \org\allbinary\layer\AllBinaryLayerCircularPool {
    public static $jci_LifeLayerCircularStaticPool = false;

    public static function jclinit() {
        if (self::$jci_LifeLayerCircularStaticPool) {
            return;
        }
        self::$jci_LifeLayerCircularStaticPool = true;
    }

    public function initFields_LifeLayerCircularStaticPool() {
        return $this;
    }
    public function jinit_LifeLayerCircularStaticPool_2($allbinaryLayerFactoryInterface, $total) {
        $this->jinit_AllBinaryLayerCircularPool_0();
        $this->initFields_LifeLayerCircularStaticPool();
        parent::initAllBinaryLayerCircularPool_2($allbinaryLayerFactoryInterface, $total);
        return $this;
    }
    public function visit_1($sourceLayerInterface) {
        $lifeLayer = $this->getNextInstance_0();
        $lifeInterfaceCompositeInterface = $sourceLayerInterface;
        $lifeInterface = $lifeInterfaceCompositeInterface->getLifeInterface_0();
        $lifeLayer->visit_1($lifeInterface);
    }
}

\org\allbinary\game\ag\layer\pickup\life\LifeLayerCircularStaticPool::jclinit();

