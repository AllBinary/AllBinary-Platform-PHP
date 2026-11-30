<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialGameInputInterfaceProcessor extends \org\allbinary\game\input\GameInputProcessor {
    public $specialGameInputInterface = null;
    public static $jci_SpecialGameInputInterfaceProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialGameInputInterfaceProcessor) {
            return;
        }
        self::$jci_SpecialGameInputInterfaceProcessor = true;
    }

    public function initFields_SpecialGameInputInterfaceProcessor() {
        return $this;
    }
    public function jinit_SpecialGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_GameInputProcessor_0();
        $this->initFields_SpecialGameInputInterfaceProcessor();
        $this->specialGameInputInterface = $collidableDestroyableDamageableLayer;
        return $this;
    }
}

\org\allbinary\game\layer\special\SpecialGameInputInterfaceProcessor::jclinit();

