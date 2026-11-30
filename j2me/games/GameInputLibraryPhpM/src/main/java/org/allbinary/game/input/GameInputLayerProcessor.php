<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class GameInputLayerProcessor extends \org\allbinary\layer\LayerProcessor {
    public static $jci_GameInputLayerProcessor = false;

    public static function jclinit() {
        if (self::$jci_GameInputLayerProcessor) {
            return;
        }
        self::$jci_GameInputLayerProcessor = true;
    }

    public function initFields_GameInputLayerProcessor() {
        return $this;
    }
    public function jinit_GameInputLayerProcessor_0() {
        $this->jinit_LayerProcessor_1((new \org\allbinary\game\input\GameInputLayerManager())->jinit_GameInputLayerManager_0());
        $this->initFields_GameInputLayerProcessor();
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

\org\allbinary\game\input\GameInputLayerProcessor::jclinit();

