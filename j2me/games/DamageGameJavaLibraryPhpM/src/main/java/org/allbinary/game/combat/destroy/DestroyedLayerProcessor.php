<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\combat\destroy;

class DestroyedLayerProcessor extends \org\allbinary\layer\BasicLayerProcessor {
    public static $jci_DestroyedLayerProcessor = false;
    public static $DESTROYED_LAYER_PROCESSOR = null;

    public static function jclinit() {
        if (self::$jci_DestroyedLayerProcessor) {
            return;
        }
        self::$jci_DestroyedLayerProcessor = true;
        self::$DESTROYED_LAYER_PROCESSOR = \org\allbinary\layer\BasicLayerProcessor::$NULL_LAYER_PROCESSOR;
    }

    public function initFields_DestroyedLayerProcessor() {
        return $this;
    }
    public function jinit_DestroyedLayerProcessor_0() {
        $this->jinit_BasicLayerProcessor_0();
        $this->initFields_DestroyedLayerProcessor();
        return $this;
    }
    public static function init_0() {
        self::$DESTROYED_LAYER_PROCESSOR = (new \org\allbinary\game\combat\destroy\DestroyedLayerProcessor())->jinit_DestroyedLayerProcessor_0();
    }
    public static function getInstance_0() {
        return self::$DESTROYED_LAYER_PROCESSOR;
    }
    public function process_1($allBinaryLayerManager) {
        $list = $this->getList_0();
        $size = $list->size_0();
        $destroyedEventHandler = \org\allbinary\game\combat\destroy\event\DestroyedEventHandler::getInstance_0();
        $destroyEventCircularStaticPool = \org\allbinary\game\combat\destroy\event\DestroyEventCircularStaticPool::getInstance_0();
        $destroyedEvent = null;
        $layerInterface = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $layerInterfaceCanBeNull = $list->objectArray[$index];
            if (($layerInterfaceCanBeNull !== null)) {
                $layerInterface = $layerInterfaceCanBeNull;
                $allBinaryLayerManager->remove_1($layerInterface);
                $destroyedEvent = $destroyEventCircularStaticPool->getInstanceForLayer_1($layerInterface);
                $destroyedEventHandler->fireEvent_1($destroyedEvent);
                $layerInterface->release_0();
            } else {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            }
        }
        $list->clear_0();
    }
}

\org\allbinary\game\combat\destroy\DestroyedLayerProcessor::jclinit();

