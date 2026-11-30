<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class GameProcessor extends \org\allbinary\canvas\Processor {
    public $gameCanvas = null;
    public static $jci_GameProcessor = false;

    public static function jclinit() {
        if (self::$jci_GameProcessor) {
            return;
        }
        self::$jci_GameProcessor = true;
    }

    public function initFields_GameProcessor() {
        return $this;
    }
    public function jinit_GameProcessor_1($gameCanvas) {
        $this->jinit_Processor_0();
        $this->initFields_GameProcessor();
        $this->gameCanvas = $gameCanvas;
        return $this;
    }
    public function process_0() {
        $this->gameCanvas->processPlayingGame_0();
    }
}

\org\allbinary\game\displayable\canvas\GameProcessor::jclinit();

