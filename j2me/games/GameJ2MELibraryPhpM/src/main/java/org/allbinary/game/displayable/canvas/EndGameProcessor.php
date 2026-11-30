<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class EndGameProcessor extends \org\allbinary\canvas\Processor {
    public $gameStateFactory = null;
    public $gameCanvas = null;
    public $WAIT = 0;
    public static $jci_EndGameProcessor = false;

    public static function jclinit() {
        if (self::$jci_EndGameProcessor) {
            return;
        }
        self::$jci_EndGameProcessor = true;
    }

    public function initFields_EndGameProcessor() {
        $this->gameStateFactory = \org\allbinary\game\state\GameStateFactory::getInstance_0();
        $this->WAIT = 5000;
        return $this;
    }
    public function jinit_EndGameProcessor_1($gameCanvas) {
        $this->jinit_Processor_0();
        $this->initFields_EndGameProcessor();
        $this->gameCanvas = $gameCanvas;
        return $this;
    }
    public function process_0() {
        if ($this->gameCanvas->isHighScoreSubmitted_0()) {
            if ($this->gameCanvas->getGameStateTimeHelper_0()->isElapsedTNT_1($this->WAIT)) {
                if ((\JR::same($this->gameCanvas->getGameState_0(), $this->gameStateFactory->SHOW_END_RESULT_GAME_STATE))) {
                    $highScoresBase = $this->gameCanvas->highScoresHelper;
                    $highScores = $highScoresBase->getSelectedHighScores_0();
                    if ((!\JR::same($highScores, \org\allbinary\game\score\NullHighScoresSingletonFactory::getInstance_0()))) {
                        $highScoresBase->selectHighScores_0();
                        $this->gameCanvas->getRealHighScoresPaintable_0()->setHighScores_1($highScores);
                        $this->gameCanvas->setGameState_1($this->gameStateFactory->SHOW_HIGH_SCORE_GAME_STATE);
                        $this->gameCanvas->setHighScoresPaintable_1($this->gameCanvas->getRealHighScoresPaintable_0());
                    }
                } else if ((\JR::same($this->gameCanvas->getGameState_0(), $this->gameStateFactory->SHOW_HIGH_SCORE_GAME_STATE))) {
                    $this->gameCanvas->setGameState_1($this->gameStateFactory->SHOW_END_RESULT_GAME_STATE);
                    $this->gameCanvas->setHighScoresPaintable_1(\org\allbinary\graphics\paint\NullPaintable::getInstance_0());
                }
            }
        }
    }
}

\org\allbinary\game\displayable\canvas\EndGameProcessor::jclinit();

