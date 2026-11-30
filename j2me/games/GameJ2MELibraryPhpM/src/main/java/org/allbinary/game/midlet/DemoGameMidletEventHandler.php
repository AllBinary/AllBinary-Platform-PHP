<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\midlet;

class DemoGameMidletEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_DemoGameMidletEventHandler = false;
    public static $gameKeyEventHandler = null;

    public static function jclinit() {
        if (self::$jci_DemoGameMidletEventHandler) {
            return;
        }
        self::$jci_DemoGameMidletEventHandler = true;
        self::$gameKeyEventHandler = (new \org\allbinary\game\midlet\DemoGameMidletEventHandler())->jinit_DemoGameMidletEventHandler_0();
    }

    public function initFields_DemoGameMidletEventHandler() {
        return $this;
    }
    public function jinit_DemoGameMidletEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_DemoGameMidletEventHandler();
        return $this;
    }
    public static function getInstance_0() {
        return self::$gameKeyEventHandler;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $demoGameMidletEventListener = $eventListenerInterface;
        $demoGameMidletEventListener->onDemoGameMidletEvent_1($eventObject);
    }
}

\org\allbinary\game\midlet\DemoGameMidletEventHandler::jclinit();

