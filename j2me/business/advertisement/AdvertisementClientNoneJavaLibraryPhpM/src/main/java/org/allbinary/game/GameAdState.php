<?php
// Generated Code Do Not Modify
namespace org\allbinary\game;

class GameAdState extends \org\allbinary\business\advertisement\GameAdStateBase implements \org\allbinary\input\event\VirtualKeyboardEventListenerInterface {
    public static $jci_GameAdState = false;

    public static function jclinit() {
        if (self::$jci_GameAdState) {
            return;
        }
        self::$jci_GameAdState = true;
    }

    public function initFields_GameAdState() {
        return $this;
    }
    public function jinit_GameAdState_1($adConfiguration) {
        $this->jinit_GameAdStateBase_1($adConfiguration);
        $this->initFields_GameAdState();
        \org\allbinary\input\event\VirtualKeyboardEventHandler::getInstance_0()->addListenerInterface_1($this);
        return $this;
    }
    public function onVirtualKeyboardEvent_1($virtualKeyboardEvent) {
    }
    public function onEvent_1($eventObject) {
        parent::onEvent_1($eventObject);
    }
}

\org\allbinary\game\GameAdState::jclinit();

