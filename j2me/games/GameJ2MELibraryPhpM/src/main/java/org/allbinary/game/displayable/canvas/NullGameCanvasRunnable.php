<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class NullGameCanvasRunnable extends \java\lang\Object_ implements \org\allbinary\game\displayable\canvas\GameCanvasRunnableInterface {
    public $gameStateFactory = null;
    public static $jci_NullGameCanvasRunnable = false;
    public static $NULL_GAME_CANVAS_RUNNABLE = null;

    public static function jclinit() {
        if (self::$jci_NullGameCanvasRunnable) {
            return;
        }
        self::$jci_NullGameCanvasRunnable = true;
        self::$NULL_GAME_CANVAS_RUNNABLE = (new \org\allbinary\game\displayable\canvas\NullGameCanvasRunnable())->jinit_NullGameCanvasRunnable_0();
    }

    public function initFields_NullGameCanvasRunnable() {
        $this->gameStateFactory = \org\allbinary\game\state\GameStateFactory::getInstance_0();
        return $this;
    }

    public function jinit_NullGameCanvasRunnable_0() {
        $this->jinit_Object_0();
        $this->initFields_NullGameCanvasRunnable();
        return $this;
    }
    public function getTitle_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function isInitialized_0() {
        return false;
    }
    public function isPaused_0() {
        return false;
    }
    public function unPause_0() {
    }
    public function pause_0() {
    }
    public function isHighScoreSubmitted_0() {
        return false;
    }
    public function setHighScoreSubmitted_1($highScoreSubmitted) {
    }
    public function processGameOver_0() {
    }
    public function isGameOver_0() {
        return false;
    }
    public function initCommands_1($cmdListener) {
    }
    public function getCurrentStateHashtable_0() {
        return \org\allbinary\logic\StdUtil::getInstance_0()->NULL_TABLE;
    }
    public function getLoadStateHashtable_0() {
        return \org\allbinary\logic\StdUtil::getInstance_0()->NULL_TABLE;
    }
    public function setLoadStateHashtable_1($hashtable) {
    }
    public function getType_0() {
        return -1;
    }
    public function setGameState_1($gameState) {
    }
    public function getGameState_0() {
        return $this->gameStateFactory->NO_GAME_STATE;
    }
    public function itemStateChanged_1($item) {
    }
    public function paint_1($graphics) {
    }
    public function paintThreed_1($graphics) {
    }
    public function isRunning_0() {
        return false;
    }
    public function setRunning_1($isRunning) {
    }
    public function setThread_1($thread) {
    }
    public function run_0() {
    }
}

\org\allbinary\game\displayable\canvas\NullGameCanvasRunnable::jclinit();

