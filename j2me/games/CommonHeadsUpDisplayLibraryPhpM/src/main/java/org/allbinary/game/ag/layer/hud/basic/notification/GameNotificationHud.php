<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\hud\basic\notification;

class GameNotificationHud extends \org\allbinary\game\graphics\hud\BasicHud implements \org\allbinary\game\layer\hud\event\GameNotificationListenerInterface {
    public $METHOD_NAME = null;
    public $lastGameNotificationEvent = null;
    public static $jci_GameNotificationHud = false;
    public static $NULL_GAME_NOTIFICATION = null;

    public static function jclinit() {
        if (self::$jci_GameNotificationHud) {
            return;
        }
        self::$jci_GameNotificationHud = true;
        self::$NULL_GAME_NOTIFICATION = (new \org\allbinary\game\ag\layer\hud\basic\notification\GameNotificationHud())->jinit_GameNotificationHud_4(\org\allbinary\game\graphics\hud\BasicHudFactory::getInstance_0()->TOPCENTER, \org\allbinary\game\graphics\hud\BasicHudFactory::getInstance_0()->HORIZONTAL, 0, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->RED);
    }

    public function initFields_GameNotificationHud() {
        $this->METHOD_NAME = 'onGameNotificationEvent';
        $this->lastGameNotificationEvent = \org\allbinary\game\ag\layer\hud\basic\notification\GameNotification::$NULL_GAME_NOTIFICATION_EVENT;
        return $this;
    }
    public function jinit_GameNotificationHud_4($location, $direction, $bufferZone, $basicColor) {
        $this->jinit_BasicHud_4($location, $direction, $bufferZone, $basicColor);
        $this->initFields_GameNotificationHud();
        return $this;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onGameNotificationEvent_1($gameNotificationEvent) {
        if (($this->lastGameNotificationEvent !== $gameNotificationEvent)) {
            $this->lastGameNotificationEvent = $gameNotificationEvent;
            $this->logUtil->putF_3($gameNotificationEvent->getString_0(), $this, $this->METHOD_NAME);
        }
        $this->add_4($gameNotificationEvent->getString_0(), $gameNotificationEvent->getSeconds_0(), $gameNotificationEvent->getBasicColorP_0(), $gameNotificationEvent->getPermanent_0());
    }
    public function add_4($string, $seconds, $basicColor, $permanent) {
    }
    public function processTick_0() {
    }
    public function paint_1($graphics) {
    }
    public function clear_0() {
    }
}

\org\allbinary\game\ag\layer\hud\basic\notification\GameNotificationHud::jclinit();

