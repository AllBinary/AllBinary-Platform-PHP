<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\rts\technology\event;

class TechEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_TechEventHandler = false;
    public static $eventHandler = null;

    public static function jclinit() {
        if (self::$jci_TechEventHandler) {
            return;
        }
        self::$jci_TechEventHandler = true;
        self::$eventHandler = (new \org\allbinary\game\rts\technology\event\TechEventHandler())->jinit_TechEventHandler_0();
    }

    public function initFields_TechEventHandler() {
        return $this;
    }
    public function jinit_TechEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_TechEventHandler();
        return $this;
    }
    public static function getInstance_0() {
        return self::$eventHandler;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $techEventListenerInterface = ($eventListenerInterface);
        $techEventListenerInterface->onTechEvent_1($eventObject);
    }
}

\org\allbinary\game\rts\technology\event\TechEventHandler::jclinit();

