<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer;

class SingleLayerLayerProcessor extends \org\allbinary\layer\LayerProcessor {
    public static $jci_SingleLayerLayerProcessor = false;

    public static function jclinit() {
        if (self::$jci_SingleLayerLayerProcessor) {
            return;
        }
        self::$jci_SingleLayerLayerProcessor = true;
    }

    public function initFields_SingleLayerLayerProcessor() {
        return $this;
    }
    public function jinit_SingleLayerLayerProcessor_0() {
        $this->jinit_LayerProcessor_1((new \org\allbinary\layer\SingleLayerLayerManager())->jinit_SingleLayerLayerManager_0());
        $this->initFields_SingleLayerLayerProcessor();
        return $this;
    }
    public function process_1($allBinaryLayerManager) {
        $layerManager = $this->getLayerManager_0();
        $this->processAt_3($allBinaryLayerManager, $layerManager->getLayerAt_1(0), 0);
    }
}

\org\allbinary\layer\SingleLayerLayerProcessor::jclinit();

