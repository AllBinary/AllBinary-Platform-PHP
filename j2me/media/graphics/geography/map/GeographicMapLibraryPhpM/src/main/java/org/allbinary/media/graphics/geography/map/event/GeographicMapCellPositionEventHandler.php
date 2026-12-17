<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\event;

class GeographicMapCellPositionEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $list = null;
    public static $jci_GeographicMapCellPositionEventHandler = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GeographicMapCellPositionEventHandler) {
            return;
        }
        self::$jci_GeographicMapCellPositionEventHandler = true;
        self::$instance = (new \org\allbinary\media\graphics\geography\map\event\GeographicMapCellPositionEventHandler())->jinit_GeographicMapCellPositionEventHandler_0();
    }

    public function initFields_GeographicMapCellPositionEventHandler() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_GeographicMapCellPositionEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_GeographicMapCellPositionEventHandler();
        return $this;
    }
    public function addListener_1($miniMapLayer) {
        if ((!$this->list->contains_1($miniMapLayer))) {
            $this->list->add_1($miniMapLayer);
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
                $miniMapLayer = $this->list->get_1($index);
                $miniMapLayer->onGeographicMapCellPositionEvent_1($eventObject);
            } catch (\Throwable $jxN70591) {
                $jcN70591 = \JR::caught($jxN70591);
                if (($jcN70591 instanceof \java\lang\Exception)) {
                    $e = $jcN70591;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN70591;
                }
            }
        }
        parent::fireEvent_1($eventObject);
    }
    public function fireRemoveEvent_1($eventObject) {
        $list = $this->eventListenerInterfaceList;
        $index = $this->list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            try {
                $miniMapLayer = $this->list->get_1($index);
                $miniMapLayer->onRemoveGeographicMapCellPositionEvent_1($eventObject);
            } catch (\Throwable $jxN71031) {
                $jcN71031 = \JR::caught($jxN71031);
                if (($jcN71031 instanceof \java\lang\Exception)) {
                    $e = $jcN71031;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN71031;
                }
            }
        }
        $eventListenerInterface = null;
        $geographicMapCellPositionEventListenerInterface = null;
        $size = $list->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            try {
                $eventListenerInterface = $list->get_1($index);
                $geographicMapCellPositionEventListenerInterface = ($eventListenerInterface);
                $geographicMapCellPositionEventListenerInterface->onRemoveGeographicMapCellPositionEvent_1($eventObject);
            } catch (\Throwable $jxN71439) {
                $jcN71439 = \JR::caught($jxN71439);
                if (($jcN71439 instanceof \java\lang\Exception)) {
                    $e = $jcN71439;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN71439;
                }
            }
        }
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $geographicMapCellPositionEventListenerInterface = ($eventListenerInterface);
        $geographicMapCellPositionEventListenerInterface->onGeographicMapCellPositionEvent_1($eventObject);
    }
}

\org\allbinary\media\graphics\geography\map\event\GeographicMapCellPositionEventHandler::jclinit();

