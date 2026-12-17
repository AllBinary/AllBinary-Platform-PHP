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
            } catch (\Throwable $jxN68418) {
                $jcN68418 = \JR::caught($jxN68418);
                if (($jcN68418 instanceof \java\lang\Exception)) {
                    $e = $jcN68418;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN68418;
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
            } catch (\Throwable $jxN68911) {
                $jcN68911 = \JR::caught($jxN68911);
                if (($jcN68911 instanceof \java\lang\Exception)) {
                    $e = $jcN68911;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN68911;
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
            } catch (\Throwable $jxN69353) {
                $jcN69353 = \JR::caught($jxN69353);
                if (($jcN69353 instanceof \java\lang\Exception)) {
                    $e = $jcN69353;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN69353;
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

