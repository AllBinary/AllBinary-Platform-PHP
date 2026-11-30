<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer\event;

class LayerManagerEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $list = null;
    public $CREATE = null;
    public $DELETE = null;
    public static $jci_LayerManagerEventHandler = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LayerManagerEventHandler) {
            return;
        }
        self::$jci_LayerManagerEventHandler = true;
        self::$instance = (new \org\allbinary\layer\event\LayerManagerEventHandler())->jinit_LayerManagerEventHandler_0();
    }

    public function initFields_LayerManagerEventHandler() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->CREATE = 'Create';
        $this->DELETE = 'Delete';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_LayerManagerEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_LayerManagerEventHandler();
        return $this;
    }
    public function addListener_1($layerManagerEventListener) {
        if ((!$this->list->contains_1($layerManagerEventListener))) {
            $this->list->add_1($layerManagerEventListener);
        }
    }
    public function removeAllListeners_0() {
        $this->list->clear_0();
        parent::removeAllListeners_0();
    }
    public function removeListener_1($eventListenerInterface) {
        $this->list->remove_1($eventListenerInterface);
        parent::removeListener_1($eventListenerInterface);
    }
    public function fireEvent_1($eventObject) {
        $index = $this->list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            try {
                $layerManagerEventListener = $this->list->objectArray[$index];
                $layerManagerEventListener->onCreateLayerManagerEvent_1($eventObject);
            } catch (\Throwable $jxN68392) {
                $jcN68392 = \JR::caught($jxN68392);
                if (($jcN68392 instanceof \java\lang\Exception)) {
                    $e = $jcN68392;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN68392;
                }
            }
        }
        parent::fireEvent_1($eventObject);
    }
    public function fireDeleteEvent_1($eventObject) {
        $index = $this->list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            try {
                $layerManagerEventListener = $this->list->objectArray[$index];
                $layerManagerEventListener->onDeleteLayerManagerEvent_1($eventObject);
            } catch (\Throwable $jxN68885) {
                $jcN68885 = \JR::caught($jxN68885);
                if (($jcN68885 instanceof \java\lang\Exception)) {
                    $e = $jcN68885;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN68885;
                }
            }
        }
        $eventListenerInterfaceList = $this->eventListenerInterfaceList;
        $eventListenerInterface = null;
        $layerManagerEventListenerInterface = null;
        $listenerIndex = 0;
        while (($listenerIndex < $eventListenerInterfaceList->size_0())) {
            try {
                $eventListenerInterface = $eventListenerInterfaceList->objectArray[$listenerIndex];
                $layerManagerEventListenerInterface = ($eventListenerInterface);
                $layerManagerEventListenerInterface->onDeleteLayerManagerEvent_1($eventObject);
            } catch (\Throwable $jxN69327) {
                $jcN69327 = \JR::caught($jxN69327);
                if (($jcN69327 instanceof \java\lang\Exception)) {
                    $e = $jcN69327;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN69327;
                }
            }
            $listenerIndex = \JR::i32($listenerIndex + 1);
        }
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $layerManagerEventListenerInterface = ($eventListenerInterface);
        $layerManagerEventListenerInterface->onCreateLayerManagerEvent_1($eventObject);
    }
}

\org\allbinary\layer\event\LayerManagerEventHandler::jclinit();

