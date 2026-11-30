<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class PlayerGameInput extends \org\allbinary\game\input\GameInput implements \org\allbinary\game\input\event\GameKeyEventListenerInterface {
    public $gameInputStrings = null;
    public $playerInputId = 0;
    public static $jci_PlayerGameInput = false;

    public static function jclinit() {
        if (self::$jci_PlayerGameInput) {
            return;
        }
        self::$jci_PlayerGameInput = true;
    }

    public function initFields_PlayerGameInput() {
        $this->gameInputStrings = \org\allbinary\game\input\GameInputStrings::getInstance_0();
        return $this;
    }
    public function jinit_PlayerGameInput_3($gameKeyEventList, $removalGameKeyEventList, $playerInputId) {
        $this->jinit_GameInput_2($gameKeyEventList, $removalGameKeyEventList);
        $this->initFields_PlayerGameInput();
        $this->playerInputId = $playerInputId;
        return $this;
    }
    public function onPressGameKeyEvent_1($gameKeyEvent) {
        $this->add_1($gameKeyEvent);
        $this->addForRemoval_1($gameKeyEvent);
    }
    public function onDownGameKeyEvent_1($gameKeyEvent) {
        $this->add_1($gameKeyEvent);
    }
    public function onDownKeyEvent_1($gameKeyEvent) {
        $this->add_1($gameKeyEvent);
        $this->addForRemoval_1($gameKeyEvent);
    }
    public function onDownKey_1($gameKeyEvent) {
        \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL)->append_1(\JN::toString_0($gameKeyEvent))->toString_0(), $this, $this->gameInputStrings->ON_DOWN_GAME_KEY);
    }
    public function onUpGameKeyEvent_1($gameKeyEvent) {
        $this->addForRemoval_1($gameKeyEvent);
    }
    public function onUpKeyEvent_1($gameKeyEvent) {
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function getPlayerInputId_0() {
        return $this->playerInputId;
    }
}

\org\allbinary\game\input\PlayerGameInput::jclinit();

