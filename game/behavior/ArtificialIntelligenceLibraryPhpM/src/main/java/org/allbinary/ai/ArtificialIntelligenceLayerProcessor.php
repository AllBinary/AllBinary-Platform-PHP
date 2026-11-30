<?php
// Generated Code Do Not Modify
namespace org\allbinary\ai;

class ArtificialIntelligenceLayerProcessor extends \org\allbinary\layer\LayerProcessor {
    public static $jci_ArtificialIntelligenceLayerProcessor = false;

    public static function jclinit() {
        if (self::$jci_ArtificialIntelligenceLayerProcessor) {
            return;
        }
        self::$jci_ArtificialIntelligenceLayerProcessor = true;
    }

    public function initFields_ArtificialIntelligenceLayerProcessor() {
        return $this;
    }
    public function jinit_ArtificialIntelligenceLayerProcessor_0() {
        $this->jinit_LayerProcessor_1((new \org\allbinary\ai\ArtificialIntelligenceLayerManager())->jinit_ArtificialIntelligenceLayerManager_0());
        $this->initFields_ArtificialIntelligenceLayerProcessor();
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

\org\allbinary\ai\ArtificialIntelligenceLayerProcessor::jclinit();

