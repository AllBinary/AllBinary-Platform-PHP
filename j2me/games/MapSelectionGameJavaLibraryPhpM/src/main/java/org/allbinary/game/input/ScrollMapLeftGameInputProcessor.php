<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class ScrollMapLeftGameInputProcessor extends \org\allbinary\game\input\ScrollMapGameInputProcessor {
    public static $jci_ScrollMapLeftGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_ScrollMapLeftGameInputProcessor) {
            return;
        }
        self::$jci_ScrollMapLeftGameInputProcessor = true;
    }

    public function initFields_ScrollMapLeftGameInputProcessor() {
        return $this;
    }
    public function jinit_ScrollMapLeftGameInputProcessor_1($scrollMapPlayerGameInput) {
        $this->jinit_ScrollMapGameInputProcessor_1($scrollMapPlayerGameInput);
        $this->initFields_ScrollMapLeftGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->scrollMapPlayerGameInput->left_0();
    }
}

\org\allbinary\game\input\ScrollMapLeftGameInputProcessor::jclinit();

