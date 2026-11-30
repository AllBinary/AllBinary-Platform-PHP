<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\drop;

class DropLayerProcessor extends \org\allbinary\layer\BasicLayerProcessor {
    public static $jci_DropLayerProcessor = false;
    public static $LAYER_PROCESSOR = null;

    public static function jclinit() {
        if (self::$jci_DropLayerProcessor) {
            return;
        }
        self::$jci_DropLayerProcessor = true;
        self::$LAYER_PROCESSOR = (new \org\allbinary\game\layer\drop\DropLayerProcessor())->jinit_DropLayerProcessor_0();
    }

    public function initFields_DropLayerProcessor() {
        return $this;
    }
    public function jinit_DropLayerProcessor_0() {
        $this->jinit_BasicLayerProcessor_0();
        $this->initFields_DropLayerProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$LAYER_PROCESSOR;
    }
    public function process_1($allBinaryLayerManager) {
        $list = $this->getList_0();
        $size = $list->size_0();
        $layerInterface = null;
        $dropLayerInterface = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $layerInterface = $list->objectArray[$index];
            $dropLayerInterface = $layerInterface;
            $layerInterface = $dropLayerInterface->getDroppedLayer_0();
            $allBinaryLayerManager->append_1($layerInterface);
        }
        $list->clear_0();
    }
}

\org\allbinary\game\layer\drop\DropLayerProcessor::jclinit();

