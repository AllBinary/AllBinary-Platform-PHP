<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\hud\basic;

class SetAndRemoveProcessor extends \org\allbinary\canvas\Processor {
    public $updateMeasurementProcessor = null;
    public static $jci_SetAndRemoveProcessor = false;

    public static function jclinit() {
        if (self::$jci_SetAndRemoveProcessor) {
            return;
        }
        self::$jci_SetAndRemoveProcessor = true;
    }

    public function initFields_SetAndRemoveProcessor() {
        return $this;
    }
    public function jinit_SetAndRemoveProcessor_1($updateMeasurementProcessor) {
        $this->jinit_Processor_0();
        $this->initFields_SetAndRemoveProcessor();
        $this->updateMeasurementProcessor = $updateMeasurementProcessor;
        return $this;
    }
    public function process_0() {
        $this->updateMeasurementProcessor->setAndRemoveProcess_0();
    }
}

\org\allbinary\game\ag\layer\hud\basic\SetAndRemoveProcessor::jclinit();

