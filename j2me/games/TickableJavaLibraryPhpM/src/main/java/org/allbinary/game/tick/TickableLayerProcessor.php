<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\tick;

class TickableLayerProcessor extends \org\allbinary\layer\LayerProcessor {
    public static $jci_TickableLayerProcessor = false;

    public static function jclinit() {
        if (self::$jci_TickableLayerProcessor) {
            return;
        }
        self::$jci_TickableLayerProcessor = true;
    }

    public function initFields_TickableLayerProcessor() {
        return $this;
    }
    public function jinit_TickableLayerProcessor_0() {
        $this->jinit_LayerProcessor_1((new \org\allbinary\game\tick\TickableLayerManager())->jinit_TickableLayerManager_0());
        $this->initFields_TickableLayerProcessor();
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

\org\allbinary\game\tick\TickableLayerProcessor::jclinit();

