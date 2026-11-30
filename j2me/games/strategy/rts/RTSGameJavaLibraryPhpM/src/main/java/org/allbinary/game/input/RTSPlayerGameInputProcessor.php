<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class RTSPlayerGameInputProcessor extends \org\allbinary\game\input\GameInputProcessor {
    public $rtsPlayerGameInput = null;
    public static $jci_RTSPlayerGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_RTSPlayerGameInputProcessor) {
            return;
        }
        self::$jci_RTSPlayerGameInputProcessor = true;
    }

    public function initFields_RTSPlayerGameInputProcessor() {
        return $this;
    }
    public function jinit_RTSPlayerGameInputProcessor_1($rtsPlayerGameInput) {
        $this->jinit_GameInputProcessor_0();
        $this->initFields_RTSPlayerGameInputProcessor();
        $this->rtsPlayerGameInput = $rtsPlayerGameInput;
        return $this;
    }
}

\org\allbinary\game\input\RTSPlayerGameInputProcessor::jclinit();

