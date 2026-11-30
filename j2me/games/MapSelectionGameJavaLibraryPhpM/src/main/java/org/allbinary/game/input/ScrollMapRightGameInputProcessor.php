<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class ScrollMapRightGameInputProcessor extends \org\allbinary\game\input\ScrollMapGameInputProcessor {
    public static $jci_ScrollMapRightGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_ScrollMapRightGameInputProcessor) {
            return;
        }
        self::$jci_ScrollMapRightGameInputProcessor = true;
    }

    public function initFields_ScrollMapRightGameInputProcessor() {
        return $this;
    }
    public function jinit_ScrollMapRightGameInputProcessor_1($scrollMapPlayerGameInput) {
        $this->jinit_ScrollMapGameInputProcessor_1($scrollMapPlayerGameInput);
        $this->initFields_ScrollMapRightGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->scrollMapPlayerGameInput->right_0();
    }
}

\org\allbinary\game\input\ScrollMapRightGameInputProcessor::jclinit();

