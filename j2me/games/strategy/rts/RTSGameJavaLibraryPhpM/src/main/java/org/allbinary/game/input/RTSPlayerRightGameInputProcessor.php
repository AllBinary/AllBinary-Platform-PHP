<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class RTSPlayerRightGameInputProcessor extends \org\allbinary\game\input\RTSPlayerGameInputProcessor {
    public static $jci_RTSPlayerRightGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_RTSPlayerRightGameInputProcessor) {
            return;
        }
        self::$jci_RTSPlayerRightGameInputProcessor = true;
    }

    public function initFields_RTSPlayerRightGameInputProcessor() {
        return $this;
    }
    public function jinit_RTSPlayerRightGameInputProcessor_1($rtsPlayerGameInput) {
        $this->jinit_RTSPlayerGameInputProcessor_1($rtsPlayerGameInput);
        $this->initFields_RTSPlayerRightGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->rtsPlayerGameInput->right_0();
    }
}

\org\allbinary\game\input\RTSPlayerRightGameInputProcessor::jclinit();

