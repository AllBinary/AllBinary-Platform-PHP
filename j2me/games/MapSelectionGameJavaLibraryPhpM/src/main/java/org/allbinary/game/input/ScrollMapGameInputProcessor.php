<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class ScrollMapGameInputProcessor extends \org\allbinary\game\input\GameInputProcessor {
    public $scrollMapPlayerGameInput = null;
    public static $jci_ScrollMapGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_ScrollMapGameInputProcessor) {
            return;
        }
        self::$jci_ScrollMapGameInputProcessor = true;
    }

    public function initFields_ScrollMapGameInputProcessor() {
        return $this;
    }
    public function jinit_ScrollMapGameInputProcessor_1($scrollMapPlayerGameInput) {
        $this->jinit_GameInputProcessor_0();
        $this->initFields_ScrollMapGameInputProcessor();
        $this->scrollMapPlayerGameInput = $scrollMapPlayerGameInput;
        return $this;
    }
}

\org\allbinary\game\input\ScrollMapGameInputProcessor::jclinit();

