<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class SelectedRTSLayersPlayerDowngradeGameInputProcessor extends \org\allbinary\game\input\SelectedRTSLayersPlayerGameInputProcessor {
    public static $jci_SelectedRTSLayersPlayerDowngradeGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SelectedRTSLayersPlayerDowngradeGameInputProcessor) {
            return;
        }
        self::$jci_SelectedRTSLayersPlayerDowngradeGameInputProcessor = true;
    }

    public function initFields_SelectedRTSLayersPlayerDowngradeGameInputProcessor() {
        return $this;
    }
    public function jinit_SelectedRTSLayersPlayerDowngradeGameInputProcessor_1($selectedRTSLayersPlayerGameInput) {
        $this->jinit_SelectedRTSLayersPlayerGameInputProcessor_1($selectedRTSLayersPlayerGameInput);
        $this->initFields_SelectedRTSLayersPlayerDowngradeGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->selectedRTSLayersPlayerGameInput->downgrade_0();
    }
}

\org\allbinary\game\input\SelectedRTSLayersPlayerDowngradeGameInputProcessor::jclinit();

