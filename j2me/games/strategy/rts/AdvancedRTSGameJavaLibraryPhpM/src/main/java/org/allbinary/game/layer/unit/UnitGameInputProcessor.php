<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\unit;

class UnitGameInputProcessor extends \org\allbinary\game\input\GameInputProcessor {
    public $unitLayer = null;
    public static $jci_UnitGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_UnitGameInputProcessor) {
            return;
        }
        self::$jci_UnitGameInputProcessor = true;
    }

    public function initFields_UnitGameInputProcessor() {
        return $this;
    }
    public function jinit_UnitGameInputProcessor_1($unitLayer) {
        $this->jinit_GameInputProcessor_0();
        $this->initFields_UnitGameInputProcessor();
        $this->unitLayer = $unitLayer;
        return $this;
    }
}

\org\allbinary\game\layer\unit\UnitGameInputProcessor::jclinit();

