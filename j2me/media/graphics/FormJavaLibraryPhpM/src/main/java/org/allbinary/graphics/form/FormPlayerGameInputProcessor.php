<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class FormPlayerGameInputProcessor extends \org\allbinary\canvas\Processor {
    public $playerGameInputCompositeInterface = null;
    public static $jci_FormPlayerGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_FormPlayerGameInputProcessor) {
            return;
        }
        self::$jci_FormPlayerGameInputProcessor = true;
    }

    public function initFields_FormPlayerGameInputProcessor() {
        return $this;
    }
    public function jinit_FormPlayerGameInputProcessor_1($playerGameInputCompositeInterface) {
        $this->jinit_Processor_0();
        $this->initFields_FormPlayerGameInputProcessor();
        $this->playerGameInputCompositeInterface = $playerGameInputCompositeInterface;
        return $this;
    }
    public function process_0() {
        $this->playerGameInputCompositeInterface->getPlayerGameInput_0()->update_0();
    }
}

\org\allbinary\graphics\form\FormPlayerGameInputProcessor::jclinit();

