<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer;

class AllBinaryLayerManager extends \org\allbinary\layer\LayerManager {
    public $layerManagerEventHandler = null;
    public $createLayerManagerEvent = null;
    public $deleteLayerManagerEvent = null;
    public $basicLayerProcessorArray = null;
    public static $jci_AllBinaryLayerManager = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryLayerManager) {
            return;
        }
        self::$jci_AllBinaryLayerManager = true;
    }

    public function initFields_AllBinaryLayerManager() {
        $this->layerManagerEventHandler = \org\allbinary\layer\event\LayerManagerEventHandler::getInstance_0();
        $this->createLayerManagerEvent = (new \org\allbinary\layer\event\LayerManagerEvent())->jinit_LayerManagerEvent_2($this, $this->layerManagerEventHandler->CREATE);
        $this->deleteLayerManagerEvent = (new \org\allbinary\layer\event\LayerManagerEvent())->jinit_LayerManagerEvent_2($this, $this->layerManagerEventHandler->DELETE);
        $this->basicLayerProcessorArray = \JR::newArray(0, null);
        return $this;
    }
    public function jinit_AllBinaryLayerManager_0() {
        $this->jinit_LayerManager_1(\org\allbinary\layer\LayerManagerNoDebug::getInstance_0());
        $this->initFields_AllBinaryLayerManager();
        return $this;
    }
    public function getLayerProcessorArray_0() {
        return $this->basicLayerProcessorArray;
    }
    public function setLayerProcessorArray_1($layerProcessorArray) {
        $this->basicLayerProcessorArray = $layerProcessorArray;
    }
    public function log_0() {
        $size = \count($this->basicLayerProcessorArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $layerProcessorInterface = $this->basicLayerProcessorArray[$index];
        }
    }
    public function append_1($layerInterface) {
        if ((!$this->contains_1($layerInterface))) {
            $this->appendProcessors_1($layerInterface);
            parent::append_1($layerInterface);
        }
    }
    public function appendAt_2($layerInterface, $index) {
        if ((!$this->contains_1($layerInterface))) {
            $this->appendProcessors_1($layerInterface);
            parent::appendAt_2($layerInterface, $index);
        }
    }
    public function appendProcessors_1($layerInterface) {
        $this->createLayerManagerEvent->setLayerInterface_1($layerInterface);
        $this->layerManagerEventHandler->fireEvent_1($this->createLayerManagerEvent);
        $layerProcessorInterface = null;
        $index = \count($this->basicLayerProcessorArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $layerProcessorInterface = $this->basicLayerProcessorArray[$index];
            if ($layerProcessorInterface->isProcessorLayer_1($layerInterface)) {
                $layerProcessorInterface->getLayerManager_0()->append_1($layerInterface);
            }
        }
    }
    public function remove_1($layerInterface) {
        $this->deleteLayerManagerEvent->setLayerInterface_1($layerInterface);
        $this->layerManagerEventHandler->fireDeleteEvent_1($this->deleteLayerManagerEvent);
        $layerProcessorInterface = null;
        $index = \count($this->basicLayerProcessorArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $layerProcessorInterface = $this->basicLayerProcessorArray[$index];
            $layerProcessorInterface->getLayerManager_0()->remove_1($layerInterface);
        }
        parent::remove_1($layerInterface);
    }
    public function process_0() {
        $layerProcessorInterface = null;
        $size = \count($this->basicLayerProcessorArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $layerProcessorInterface = $this->basicLayerProcessorArray[$index];
            $layerProcessorInterface->process_1($this);
        }
    }
    public function cleanup_0() {
        $layerProcessorInterface = null;
        $size = \count($this->basicLayerProcessorArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $layerProcessorInterface = $this->basicLayerProcessorArray[$index];
            $layerProcessorInterface->getLayerManager_0()->cleanup_0();
        }
        parent::cleanup_0();
    }
}

\org\allbinary\layer\AllBinaryLayerManager::jclinit();

