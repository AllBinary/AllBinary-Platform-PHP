<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\midlet;

class GameMidletEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_GameMidletEventHandler = false;
    public static $gameKeyEventHandler = null;

    public static function jclinit() {
        if (self::$jci_GameMidletEventHandler) {
            return;
        }
        self::$jci_GameMidletEventHandler = true;
        self::$gameKeyEventHandler = (new \org\allbinary\game\midlet\GameMidletEventHandler())->jinit_GameMidletEventHandler_0();
    }

    public function initFields_GameMidletEventHandler() {
        return $this;
    }
    public function jinit_GameMidletEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_GameMidletEventHandler();
        return $this;
    }
    public static function getInstance_0() {
        return self::$gameKeyEventHandler;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $gameMidletEventListener = $eventListenerInterface;
        $gameMidletEventListener->onGameEnd_1($eventObject);
    }
}

\org\allbinary\game\midlet\GameMidletEventHandler::jclinit();

