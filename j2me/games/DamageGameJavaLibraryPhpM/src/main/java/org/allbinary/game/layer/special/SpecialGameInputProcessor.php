<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialGameInputProcessor extends \org\allbinary\game\input\GameInputProcessor {
    public $collidableDestroyableDamageableLayer = null;
    public static $jci_SpecialGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialGameInputProcessor) {
            return;
        }
        self::$jci_SpecialGameInputProcessor = true;
    }

    public function initFields_SpecialGameInputProcessor() {
        return $this;
    }
    public function jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_GameInputProcessor_0();
        $this->initFields_SpecialGameInputProcessor();
        $this->collidableDestroyableDamageableLayer = $collidableDestroyableDamageableLayer;
        return $this;
    }
}

\org\allbinary\game\layer\special\SpecialGameInputProcessor::jclinit();

