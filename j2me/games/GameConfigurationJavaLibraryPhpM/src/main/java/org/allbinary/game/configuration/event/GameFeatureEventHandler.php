<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\event;

class GameFeatureEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_GameFeatureEventHandler = false;
    public static $gameKeyEventHandler = null;

    public static function jclinit() {
        if (self::$jci_GameFeatureEventHandler) {
            return;
        }
        self::$jci_GameFeatureEventHandler = true;
        self::$gameKeyEventHandler = (new \org\allbinary\game\configuration\event\GameFeatureEventHandler())->jinit_GameFeatureEventHandler_0();
    }

    public function initFields_GameFeatureEventHandler() {
        return $this;
    }
    public function jinit_GameFeatureEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_GameFeatureEventHandler();
        return $this;
    }
    public static function getInstance_0() {
        return self::$gameKeyEventHandler;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $gameFeatureListenerInterface = ($eventListenerInterface);
        $gameFeatureListenerInterface->onGameFeatureChange_1($eventObject);
    }
}

\org\allbinary\game\configuration\event\GameFeatureEventHandler::jclinit();

