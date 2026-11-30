<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class ScrollMapUpGameInputProcessor extends \org\allbinary\game\input\ScrollMapGameInputProcessor {
    public static $jci_ScrollMapUpGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_ScrollMapUpGameInputProcessor) {
            return;
        }
        self::$jci_ScrollMapUpGameInputProcessor = true;
    }

    public function initFields_ScrollMapUpGameInputProcessor() {
        return $this;
    }
    public function jinit_ScrollMapUpGameInputProcessor_1($scrollMapPlayerGameInput) {
        $this->jinit_ScrollMapGameInputProcessor_1($scrollMapPlayerGameInput);
        $this->initFields_ScrollMapUpGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->scrollMapPlayerGameInput->up_0();
    }
}

\org\allbinary\game\input\ScrollMapUpGameInputProcessor::jclinit();

