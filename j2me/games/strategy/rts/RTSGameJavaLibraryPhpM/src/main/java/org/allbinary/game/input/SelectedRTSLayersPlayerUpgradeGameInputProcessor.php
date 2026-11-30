<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class SelectedRTSLayersPlayerUpgradeGameInputProcessor extends \org\allbinary\game\input\SelectedRTSLayersPlayerGameInputProcessor {
    public static $jci_SelectedRTSLayersPlayerUpgradeGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SelectedRTSLayersPlayerUpgradeGameInputProcessor) {
            return;
        }
        self::$jci_SelectedRTSLayersPlayerUpgradeGameInputProcessor = true;
    }

    public function initFields_SelectedRTSLayersPlayerUpgradeGameInputProcessor() {
        return $this;
    }
    public function jinit_SelectedRTSLayersPlayerUpgradeGameInputProcessor_1($selectedRTSLayersPlayerGameInput) {
        $this->jinit_SelectedRTSLayersPlayerGameInputProcessor_1($selectedRTSLayersPlayerGameInput);
        $this->initFields_SelectedRTSLayersPlayerUpgradeGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->selectedRTSLayersPlayerGameInput->upgrade_0();
    }
}

\org\allbinary\game\input\SelectedRTSLayersPlayerUpgradeGameInputProcessor::jclinit();

