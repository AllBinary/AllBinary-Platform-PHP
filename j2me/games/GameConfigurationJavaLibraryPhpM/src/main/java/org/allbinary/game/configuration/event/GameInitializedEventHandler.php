<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\event;

class GameInitializedEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_GameInitializedEventHandler = false;
    public static $gameKeyEventHandler = null;

    public static function jclinit() {
        if (self::$jci_GameInitializedEventHandler) {
            return;
        }
        self::$jci_GameInitializedEventHandler = true;
        self::$gameKeyEventHandler = (new \org\allbinary\game\configuration\event\GameInitializedEventHandler())->jinit_GameInitializedEventHandler_0();
    }

    public function initFields_GameInitializedEventHandler() {
        return $this;
    }
    public function jinit_GameInitializedEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_GameInitializedEventHandler();
        return $this;
    }
    public static function getInstance_0() {
        return self::$gameKeyEventHandler;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $gameInitializedListenerInterface = ($eventListenerInterface);
        $gameInitializedListenerInterface->onGameInitialized_1($eventObject);
    }
}

\org\allbinary\game\configuration\event\GameInitializedEventHandler::jclinit();

