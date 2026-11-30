<?php
// Generated Code Do Not Modify
namespace org\allbinary\ai;

class OptimizedArtificialIntelligenceLayerProcessorForCollidableLayer extends \org\allbinary\layer\LayerProcessor {
    public static $jci_OptimizedArtificialIntelligenceLayerProcessorForCollidableLayer = false;

    public static function jclinit() {
        if (self::$jci_OptimizedArtificialIntelligenceLayerProcessorForCollidableLayer) {
            return;
        }
        self::$jci_OptimizedArtificialIntelligenceLayerProcessorForCollidableLayer = true;
    }

    public function initFields_OptimizedArtificialIntelligenceLayerProcessorForCollidableLayer() {
        return $this;
    }
    public function jinit_OptimizedArtificialIntelligenceLayerProcessorForCollidableLayer_0() {
        $this->jinit_LayerProcessor_1((new \org\allbinary\ai\OptimizedArtificialIntelligenceLayerManager())->jinit_OptimizedArtificialIntelligenceLayerManager_0());
        $this->initFields_OptimizedArtificialIntelligenceLayerProcessorForCollidableLayer();
        return $this;
    }
    public function processAt_3($allBinaryLayerManager, $layerInterface, $index) {
        $artificialIntelligenceCompositeInterface = $layerInterface;
        $artificialIntelligenceCompositeInterface->getArtificialIntelligenceInterface_0()->processAI_1($allBinaryLayerManager);
    }
    public function isProcessorLayer_1($layerInterface) {
        if ($layerInterface->implmentsArtificialIntelligenceCompositeInterface_0()) {
            return true;
        } else {
            return false;
        }
    }
}

\org\allbinary\ai\OptimizedArtificialIntelligenceLayerProcessorForCollidableLayer::jclinit();

