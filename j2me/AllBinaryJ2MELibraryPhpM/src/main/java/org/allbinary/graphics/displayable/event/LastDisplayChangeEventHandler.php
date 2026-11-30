<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable\event;

class LastDisplayChangeEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_LastDisplayChangeEventHandler = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_LastDisplayChangeEventHandler) {
            return;
        }
        self::$jci_LastDisplayChangeEventHandler = true;
        self::$SINGLETON = (new \org\allbinary\graphics\displayable\event\LastDisplayChangeEventHandler())->jinit_LastDisplayChangeEventHandler_0();
    }

    public function initFields_LastDisplayChangeEventHandler() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_LastDisplayChangeEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_LastDisplayChangeEventHandler();
        return $this;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $displayChangeEventListener = ($eventListenerInterface);
        $displayChangeEventListener->onDisplayChangeEvent_1($eventObject);
    }
}

\org\allbinary\graphics\displayable\event\LastDisplayChangeEventHandler::jclinit();

