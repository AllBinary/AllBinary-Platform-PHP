<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\mapping\event;

class InputMappingEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_InputMappingEventHandler = false;
    public static $gameKeyEventHandler = null;

    public static function jclinit() {
        if (self::$jci_InputMappingEventHandler) {
            return;
        }
        self::$jci_InputMappingEventHandler = true;
        self::$gameKeyEventHandler = (new \org\allbinary\game\input\mapping\event\InputMappingEventHandler())->jinit_InputMappingEventHandler_0();
    }

    public function initFields_InputMappingEventHandler() {
        return $this;
    }
    public function jinit_InputMappingEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_InputMappingEventHandler();
        return $this;
    }
    public static function getInstance_0() {
        return self::$gameKeyEventHandler;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $inputMappingEventListenerInterface = $eventListenerInterface;
        $inputMappingEventListenerInterface->onInputMappingEvent_1($eventObject);
    }
}

\org\allbinary\game\input\mapping\event\InputMappingEventHandler::jclinit();

