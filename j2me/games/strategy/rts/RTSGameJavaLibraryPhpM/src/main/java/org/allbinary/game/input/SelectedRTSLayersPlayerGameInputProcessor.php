<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class SelectedRTSLayersPlayerGameInputProcessor extends \org\allbinary\game\input\GameInputProcessor {
    public $selectedRTSLayersPlayerGameInput = null;
    public static $jci_SelectedRTSLayersPlayerGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SelectedRTSLayersPlayerGameInputProcessor) {
            return;
        }
        self::$jci_SelectedRTSLayersPlayerGameInputProcessor = true;
    }

    public function initFields_SelectedRTSLayersPlayerGameInputProcessor() {
        return $this;
    }
    public function jinit_SelectedRTSLayersPlayerGameInputProcessor_1($selectedRTSLayersPlayerGameInput) {
        $this->jinit_GameInputProcessor_0();
        $this->initFields_SelectedRTSLayersPlayerGameInputProcessor();
        $this->selectedRTSLayersPlayerGameInput = $selectedRTSLayersPlayerGameInput;
        return $this;
    }
}

\org\allbinary\game\input\SelectedRTSLayersPlayerGameInputProcessor::jclinit();

