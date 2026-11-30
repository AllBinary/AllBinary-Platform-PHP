<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\capital\event;

class CapitalEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_CapitalEventHandler = false;

    public static function jclinit() {
        if (self::$jci_CapitalEventHandler) {
            return;
        }
        self::$jci_CapitalEventHandler = true;
    }

    public function initFields_CapitalEventHandler() {
        return $this;
    }
    public function jinit_CapitalEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_CapitalEventHandler();
        return $this;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $capitalEventListenerInterface = ($eventListenerInterface);
        $capitalEventListenerInterface->onCapitalChangeEvent_1($eventObject);
    }
}

\org\allbinary\game\layer\capital\event\CapitalEventHandler::jclinit();

