<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class RTSPlayerLeftGameInputProcessor extends \org\allbinary\game\input\RTSPlayerGameInputProcessor {
    public static $jci_RTSPlayerLeftGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_RTSPlayerLeftGameInputProcessor) {
            return;
        }
        self::$jci_RTSPlayerLeftGameInputProcessor = true;
    }

    public function initFields_RTSPlayerLeftGameInputProcessor() {
        return $this;
    }
    public function jinit_RTSPlayerLeftGameInputProcessor_1($rtsPlayerGameInput) {
        $this->jinit_RTSPlayerGameInputProcessor_1($rtsPlayerGameInput);
        $this->initFields_RTSPlayerLeftGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->rtsPlayerGameInput->left_0();
    }
}

\org\allbinary\game\input\RTSPlayerLeftGameInputProcessor::jclinit();

