<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\hud\basic;

class NextUnremoveableProcessor extends \org\allbinary\canvas\Processor {
    public $updateMeasurementProcessor = null;
    public static $jci_NextUnremoveableProcessor = false;

    public static function jclinit() {
        if (self::$jci_NextUnremoveableProcessor) {
            return;
        }
        self::$jci_NextUnremoveableProcessor = true;
    }

    public function initFields_NextUnremoveableProcessor() {
        return $this;
    }
    public function jinit_NextUnremoveableProcessor_1($updateMeasurementProcessor) {
        $this->jinit_Processor_0();
        $this->initFields_NextUnremoveableProcessor();
        $this->updateMeasurementProcessor = $updateMeasurementProcessor;
        return $this;
    }
    public function process_0() {
        $this->updateMeasurementProcessor->setNextUnremoveableProcess_0();
    }
}

\org\allbinary\game\ag\layer\hud\basic\NextUnremoveableProcessor::jclinit();

