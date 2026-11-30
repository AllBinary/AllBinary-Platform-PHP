<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion\event;

class AnalogControllerConfigurationEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $list = null;
    public static $jci_AnalogControllerConfigurationEventHandler = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AnalogControllerConfigurationEventHandler) {
            return;
        }
        self::$jci_AnalogControllerConfigurationEventHandler = true;
        self::$instance = (new \org\allbinary\android\input\motion\event\AnalogControllerConfigurationEventHandler())->jinit_AnalogControllerConfigurationEventHandler_0();
    }

    public function initFields_AnalogControllerConfigurationEventHandler() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AnalogControllerConfigurationEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_AnalogControllerConfigurationEventHandler();
        return $this;
    }
    public function addListener_1($analogControllerConfigurationEventListenerInterface) {
        if ((!$this->list->contains_1($analogControllerConfigurationEventListenerInterface))) {
            $this->list->add_1($analogControllerConfigurationEventListenerInterface);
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
                $playerGameInput->onAnalogControllerConfigurationEvent_1($eventObject);
            } catch (\Throwable $jxN67682) {
                $jcN67682 = \JR::caught($jxN67682);
                if (($jcN67682 instanceof \java\lang\Exception)) {
                    $e = $jcN67682;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN67682;
                }
            }
        }
        parent::fireEvent_1($eventObject);
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $analogControllerConfigurationEventListenerInterface = ($eventListenerInterface);
        $analogControllerConfigurationEventListenerInterface->onAnalogControllerConfigurationEvent_1($eventObject);
    }
}

\org\allbinary\android\input\motion\event\AnalogControllerConfigurationEventHandler::jclinit();

