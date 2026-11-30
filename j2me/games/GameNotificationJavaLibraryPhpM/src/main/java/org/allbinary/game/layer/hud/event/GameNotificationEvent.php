<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\hud\event;

class GameNotificationEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $string = null;
    public $seconds = null;
    public $basicColor = null;
    public $removeable = null;
    public static $jci_GameNotificationEvent = false;

    public static function jclinit() {
        if (self::$jci_GameNotificationEvent) {
            return;
        }
        self::$jci_GameNotificationEvent = true;
    }

    public function initFields_GameNotificationEvent() {
        $this->string = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->basicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLACK;
        return $this;
    }
    public function jinit_GameNotificationEvent_5($anyType, $string, $seconds, $basicColor, $permanent) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_GameNotificationEvent();
        $this->setString_1($string);
        $this->seconds = $seconds;
        $this->setBasicColorP_1($basicColor);
        $this->removeable = $permanent;
        return $this;
    }
    public function getString_0() {
        return $this->string;
    }
    public function getSeconds_0() {
        return $this->seconds;
    }
    public function getBasicColorP_0() {
        return $this->basicColor;
    }
    public function getPermanent_0() {
        return $this->removeable;
    }
    public function setString_1($string) {
        $this->string = $string;
    }
    public function setBasicColorP_1($basicColor) {
        $this->basicColor = $basicColor;
    }
}

\org\allbinary\game\layer\hud\event\GameNotificationEvent::jclinit();

