<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\pickup\health;

class HealLayerCircularStaticPool extends \org\allbinary\layer\AllBinaryLayerCircularPool {
    public static $jci_HealLayerCircularStaticPool = false;

    public static function jclinit() {
        if (self::$jci_HealLayerCircularStaticPool) {
            return;
        }
        self::$jci_HealLayerCircularStaticPool = true;
    }

    public function initFields_HealLayerCircularStaticPool() {
        return $this;
    }
    public function jinit_HealLayerCircularStaticPool_2($allbinaryLayerFactoryInterface, $total) {
        $this->jinit_AllBinaryLayerCircularPool_0();
        $this->initFields_HealLayerCircularStaticPool();
        parent::initAllBinaryLayerCircularPool_2($allbinaryLayerFactoryInterface, $total);
        return $this;
    }
    public function visit_1($sourceLayerInterface) {
        $healLayer = $this->getNextInstance_0();
        $healthInterfaceCompositeInterface = $sourceLayerInterface;
        $healthInterface = $healthInterfaceCompositeInterface->getHealthInterface_0();
        $healLayer->visit_1($healthInterface);
    }
}

\org\allbinary\game\ag\layer\pickup\health\HealLayerCircularStaticPool::jclinit();

