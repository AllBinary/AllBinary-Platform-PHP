<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class RTSPlayerFireGameInputProcessor extends \org\allbinary\game\input\RTSPlayerGameInputProcessor {
    public static $jci_RTSPlayerFireGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_RTSPlayerFireGameInputProcessor) {
            return;
        }
        self::$jci_RTSPlayerFireGameInputProcessor = true;
    }

    public function initFields_RTSPlayerFireGameInputProcessor() {
        return $this;
    }
    public function jinit_RTSPlayerFireGameInputProcessor_1($rtsPlayerGameInput) {
        $this->jinit_RTSPlayerGameInputProcessor_1($rtsPlayerGameInput);
        $this->initFields_RTSPlayerFireGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->rtsPlayerGameInput->addForRemoval_1($gameKeyEvent);
    }
}

\org\allbinary\game\input\RTSPlayerFireGameInputProcessor::jclinit();

