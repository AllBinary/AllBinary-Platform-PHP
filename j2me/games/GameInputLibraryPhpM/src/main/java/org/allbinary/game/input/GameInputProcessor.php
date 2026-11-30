<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class GameInputProcessor extends \java\lang\Object_ {
    public static $jci_GameInputProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameInputProcessor) {
            return;
        }
        self::$jci_GameInputProcessor = true;
        self::$instance = (new \org\allbinary\game\input\GameInputProcessor())->jinit_GameInputProcessor_0();
    }

    public function initFields_GameInputProcessor() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_GameInputProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_GameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
    }
    public function processReleasedEvent_2($allbinaryLayerManager, $gameKeyEvent) {
    }
    public function processAnalog_3($allbinaryLayerManager, $gameKeyEvent, $analogValue) {
    }
    public function process_2($allbinaryLayerManager, $keyAsInteger) {
    }
    public function processReleased_2($allbinaryLayerManager, $keyAsInteger) {
    }
}

\org\allbinary\game\input\GameInputProcessor::jclinit();

