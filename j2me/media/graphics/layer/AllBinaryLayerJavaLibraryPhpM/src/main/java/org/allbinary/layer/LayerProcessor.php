<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer;

class LayerProcessor extends \java\lang\Object_ implements \org\allbinary\layer\LayerProcessorInterface {
    public $commonStrings = null;
    public $layerManager = null;
    public static $jci_LayerProcessor = false;

    public static function jclinit() {
        if (self::$jci_LayerProcessor) {
            return;
        }
        self::$jci_LayerProcessor = true;
    }

    public function initFields_LayerProcessor() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_LayerProcessor_1($layerManager) {
        $this->jinit_Object_0();
        $this->initFields_LayerProcessor();
        $this->layerManager = $layerManager;
        return $this;
    }
    public function processAt_3($allBinaryLayerManager, $layerInterface, $index) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function isProcessorLayer_1($layerInterface) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function getLayerManager_0() {
        return $this->layerManager;
    }
    public function process_1($allBinaryLayerManager) {
        $layerManager = $this->getLayerManager_0();
        $size = $layerManager->getSize_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->processAt_3($allBinaryLayerManager, $layerManager->getLayerAt_1($index), $index);
        }
    }
}

\org\allbinary\layer\LayerProcessor::jclinit();

