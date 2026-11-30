<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class EndLevelIntermissionProcessor extends \org\allbinary\canvas\Processor {
    public $gameCanvas = null;
    public static $jci_EndLevelIntermissionProcessor = false;

    public static function jclinit() {
        if (self::$jci_EndLevelIntermissionProcessor) {
            return;
        }
        self::$jci_EndLevelIntermissionProcessor = true;
    }

    public function initFields_EndLevelIntermissionProcessor() {
        return $this;
    }
    public function jinit_EndLevelIntermissionProcessor_1($gameCanvas) {
        $this->jinit_Processor_0();
        $this->initFields_EndLevelIntermissionProcessor();
        $this->gameCanvas = $gameCanvas;
        return $this;
    }
    public function process_0() {
        $this->gameCanvas->processEndLevelIntermissionGameState_0();
    }
}

\org\allbinary\game\displayable\canvas\EndLevelIntermissionProcessor::jclinit();

