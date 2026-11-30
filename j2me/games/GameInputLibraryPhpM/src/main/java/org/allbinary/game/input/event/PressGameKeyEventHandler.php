<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\event;

class PressGameKeyEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $list = null;
    public static $jci_PressGameKeyEventHandler = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PressGameKeyEventHandler) {
            return;
        }
        self::$jci_PressGameKeyEventHandler = true;
        self::$instance = (new \org\allbinary\game\input\event\PressGameKeyEventHandler())->jinit_PressGameKeyEventHandler_0();
    }

    public function initFields_PressGameKeyEventHandler() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_PressGameKeyEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_PressGameKeyEventHandler();
        return $this;
    }
    public function addListener_1($playerGameInput) {
        if ((!$this->list->contains_1($playerGameInput))) {
            $this->list->add_1($playerGameInput);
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
                $playerGameInput = $this->list->objectArray[$index];
                $playerGameInput->onPressGameKeyEvent_1($eventObject);
            } catch (\Throwable $jxN68959) {
                $jcN68959 = \JR::caught($jxN68959);
                if (($jcN68959 instanceof \java\lang\Exception)) {
                    $e = $jcN68959;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN68959;
                }
            }
        }
        parent::fireEvent_1($eventObject);
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $pressGameKeyEventListenerInterface = ($eventListenerInterface);
        $pressGameKeyEventListenerInterface->onPressGameKeyEvent_1($eventObject);
    }
}

\org\allbinary\game\input\event\PressGameKeyEventHandler::jclinit();

