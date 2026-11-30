<?php
// Generated Code Do Not Modify
namespace org\allbinary\view\event;

class ViewPositionEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $list = null;
    public static $jci_ViewPositionEventHandler = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_ViewPositionEventHandler) {
            return;
        }
        self::$jci_ViewPositionEventHandler = true;
        self::$SINGLETON = (new \org\allbinary\view\event\ViewPositionEventHandler())->jinit_ViewPositionEventHandler_0();
    }

    public function initFields_ViewPositionEventHandler() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_ViewPositionEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_ViewPositionEventHandler();
        return $this;
    }
    public function addListener_1($layerInterface) {
        if ((!$this->list->contains_1($layerInterface))) {
            $this->list->add_1($layerInterface);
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
                $layerInterface = $this->list->objectArray[$index];
                $layerInterface->onChangeEvent_1($eventObject);
            } catch (\Throwable $jxN69700) {
                $jcN69700 = \JR::caught($jxN69700);
                if (($jcN69700 instanceof \java\lang\Exception)) {
                    $e = $jcN69700;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN69700;
                }
            }
        }
        parent::fireEvent_1($eventObject);
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $viewPositionEventListenerInterface = ($eventListenerInterface);
        $viewPositionEventListenerInterface->onChangeEvent_1($eventObject);
    }
}

\org\allbinary\view\event\ViewPositionEventHandler::jclinit();

