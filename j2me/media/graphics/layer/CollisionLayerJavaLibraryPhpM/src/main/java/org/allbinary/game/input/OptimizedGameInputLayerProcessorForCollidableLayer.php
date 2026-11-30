<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class OptimizedGameInputLayerProcessorForCollidableLayer extends \org\allbinary\layer\LayerProcessor {
    public static $jci_OptimizedGameInputLayerProcessorForCollidableLayer = false;

    public static function jclinit() {
        if (self::$jci_OptimizedGameInputLayerProcessorForCollidableLayer) {
            return;
        }
        self::$jci_OptimizedGameInputLayerProcessorForCollidableLayer = true;
    }

    public function initFields_OptimizedGameInputLayerProcessorForCollidableLayer() {
        return $this;
    }
    public function jinit_OptimizedGameInputLayerProcessorForCollidableLayer_0() {
        $this->jinit_LayerProcessor_1((new \org\allbinary\game\input\OptimizedGameInputLayerManager())->jinit_OptimizedGameInputLayerManager_0());
        $this->initFields_OptimizedGameInputLayerProcessorForCollidableLayer();
        return $this;
    }
    public function processAt_3($allBinaryLayerManager, $layerInterface, $index) {
        $gameInputInterface = $layerInterface;
        $gameInputInterface->processInput_1($allBinaryLayerManager);
    }
    public function isProcessorLayer_1($layerInterface) {
        if ($layerInterface->implmentsGameInputInterface_0()) {
            return true;
        } else {
            return false;
        }
    }
}

\org\allbinary\game\input\OptimizedGameInputLayerProcessorForCollidableLayer::jclinit();

