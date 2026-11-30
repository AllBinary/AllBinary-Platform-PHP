<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class ScrollMapDownGameInputProcessor extends \org\allbinary\game\input\ScrollMapGameInputProcessor {
    public static $jci_ScrollMapDownGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_ScrollMapDownGameInputProcessor) {
            return;
        }
        self::$jci_ScrollMapDownGameInputProcessor = true;
    }

    public function initFields_ScrollMapDownGameInputProcessor() {
        return $this;
    }
    public function jinit_ScrollMapDownGameInputProcessor_1($scrollMapPlayerGameInput) {
        $this->jinit_ScrollMapGameInputProcessor_1($scrollMapPlayerGameInput);
        $this->initFields_ScrollMapDownGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->scrollMapPlayerGameInput->down_0();
    }
}

\org\allbinary\game\input\ScrollMapDownGameInputProcessor::jclinit();

