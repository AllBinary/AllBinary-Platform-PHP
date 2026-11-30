<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\hud\event;

class GameNotificationEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $enabled = false;
    public static $jci_GameNotificationEventHandler = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameNotificationEventHandler) {
            return;
        }
        self::$jci_GameNotificationEventHandler = true;
        self::$instance = (new \org\allbinary\game\layer\hud\event\GameNotificationEventHandler())->jinit_GameNotificationEventHandler_0();
    }

    public function initFields_GameNotificationEventHandler() {
        $this->enabled = true;
        return $this;
    }
    public function jinit_GameNotificationEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_GameNotificationEventHandler();
        return $this;
    }
    public function removeAllListeners_0() {
        $eventListenerInterface = \org\allbinary\logic\util\event\NullEventListener::$NULL_EVENT_LISTENER;
        $list = $this->eventListenerInterfaceList;
        if (($list->size_0() > 0)) {
            $eventListenerInterface = $list->objectArray[0];
        }
        parent::removeAllListeners_0();
        if ((!\JR::same($eventListenerInterface, \org\allbinary\logic\util\event\NullEventListener::$NULL_EVENT_LISTENER))) {
            $this->addListenerInterface_1($eventListenerInterface);
        }
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        if ((!$this->enabled)) {
            return;
        }
        $gameNotificationListenerInterface = $eventListenerInterface;
        $gameNotificationListenerInterface->onGameNotificationEvent_1($eventObject);
    }
}

\org\allbinary\game\layer\hud\event\GameNotificationEventHandler::jclinit();

