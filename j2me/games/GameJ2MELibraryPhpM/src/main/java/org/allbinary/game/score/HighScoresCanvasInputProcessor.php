<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class HighScoresCanvasInputProcessor extends \org\allbinary\game\input\PlayerGameInput {
    public $highScoresCanvas = null;
    public static $jci_HighScoresCanvasInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_HighScoresCanvasInputProcessor) {
            return;
        }
        self::$jci_HighScoresCanvasInputProcessor = true;
    }

    public function initFields_HighScoresCanvasInputProcessor() {
        return $this;
    }
    public function jinit_HighScoresCanvasInputProcessor_1($highScoresCanvas) {
        $this->jinit_PlayerGameInput_3((new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0(), (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0(), -1);
        $this->initFields_HighScoresCanvasInputProcessor();
        $this->highScoresCanvas = $highScoresCanvas;
        return $this;
    }
    public function open_0() {
    }
    public function close_0() {
    }
    public function onPressGameKeyEvent_1($gameKeyEvent) {
        parent::onPressGameKeyEvent_1($gameKeyEvent);
        $this->update_0();
    }
    public function onDownGameKeyEvent_1($gameKeyEvent) {
        parent::onDownGameKeyEvent_1($gameKeyEvent);
        $this->update_0();
    }
    public function onUpGameKeyEvent_1($gameKeyEvent) {
        parent::onUpGameKeyEvent_1($gameKeyEvent);
        $this->update_0();
    }
    public function paint_1($graphics) {
    }
    public function getHighScoresCanvas_0() {
        return $this->highScoresCanvas;
    }
}

\org\allbinary\game\score\HighScoresCanvasInputProcessor::jclinit();

