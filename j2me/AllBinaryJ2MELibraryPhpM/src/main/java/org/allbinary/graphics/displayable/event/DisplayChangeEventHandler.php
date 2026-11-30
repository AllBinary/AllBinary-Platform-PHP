<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable\event;

class DisplayChangeEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_DisplayChangeEventHandler = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_DisplayChangeEventHandler) {
            return;
        }
        self::$jci_DisplayChangeEventHandler = true;
        self::$SINGLETON = (new \org\allbinary\graphics\displayable\event\DisplayChangeEventHandler())->jinit_DisplayChangeEventHandler_0();
    }

    public function initFields_DisplayChangeEventHandler() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_DisplayChangeEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_DisplayChangeEventHandler();
        return $this;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $displayChangeEventListener = ($eventListenerInterface);
        $displayChangeEventListener->onDisplayChangeEvent_1($eventObject);
    }
}

\org\allbinary\graphics\displayable\event\DisplayChangeEventHandler::jclinit();

