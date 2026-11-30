<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\tick;

class OptimizedTickableLayerProcessor extends \org\allbinary\layer\LayerProcessor {
    public static $jci_OptimizedTickableLayerProcessor = false;

    public static function jclinit() {
        if (self::$jci_OptimizedTickableLayerProcessor) {
            return;
        }
        self::$jci_OptimizedTickableLayerProcessor = true;
    }

    public function initFields_OptimizedTickableLayerProcessor() {
        return $this;
    }
    public function jinit_OptimizedTickableLayerProcessor_0() {
        $this->jinit_LayerProcessor_1((new \org\allbinary\game\tick\OptimizedTickableLayerManager())->jinit_OptimizedTickableLayerManager_0());
        $this->initFields_OptimizedTickableLayerProcessor();
        return $this;
    }
    public function processAt_3($allBinaryLayerManager, $layerInterface, $index) {
        $tickableInterface = $layerInterface;
        $tickableInterface->processTick_1($allBinaryLayerManager);
    }
    public function isProcessorLayer_1($layerInterface) {
        if ($layerInterface->implmentsTickableInterface_0()) {
            return true;
        } else {
            return false;
        }
    }
}

\org\allbinary\game\tick\OptimizedTickableLayerProcessor::jclinit();

