<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class EndGameInfo extends \java\lang\Object_ {
    public $NORMAL_GAME_OVER_WIN = null;
    public $TEASER_DEMO_GAME_END_LAST_LEVEL = null;
    public $TEASER_DEMO_GAME_END = null;
    public $gameOverStr = null;
    public $winStr = null;
    public static $jci_EndGameInfo = false;

    public static function jclinit() {
        if (self::$jci_EndGameInfo) {
            return;
        }
        self::$jci_EndGameInfo = true;
    }

    public function initFields_EndGameInfo() {
        $this->NORMAL_GAME_OVER_WIN = 'You Won';
        $this->TEASER_DEMO_GAME_END_LAST_LEVEL = 'End of Demo.';
        $this->TEASER_DEMO_GAME_END = 'Demo Game Over.';
        $this->gameOverStr = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->winStr = $this->gameOverStr;
        return $this;
    }

    public function jinit_EndGameInfo_0() {
        $this->jinit_Object_0();
        $this->initFields_EndGameInfo();
        return $this;
    }
    public function update_2($gameInfo, $myCanvas) {
        if ($gameInfo->isLastLevel_0()) {
            $this->setWinStr_1($this->TEASER_DEMO_GAME_END_LAST_LEVEL);
            $this->setGameOverStr_1($this->TEASER_DEMO_GAME_END_LAST_LEVEL);
        } else {
            $this->setWinStr_1($this->NORMAL_GAME_OVER_WIN);
            $this->setGameOverStr_1($this->TEASER_DEMO_GAME_END);
        }
    }
    public function getGameOverStr_0() {
        return $this->gameOverStr;
    }
    public function setGameOverStr_1($gameOverStr) {
        $this->gameOverStr = $gameOverStr;
    }
    public function getWinStr_0() {
        return $this->winStr;
    }
    public function setWinStr_1($winStr) {
        $this->winStr = $winStr;
    }
}

\org\allbinary\game\displayable\canvas\EndGameInfo::jclinit();

