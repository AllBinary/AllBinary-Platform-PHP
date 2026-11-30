<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class TempHorizontalFormProcessor extends \org\allbinary\canvas\Processor {
    public $scrollCurrentSelectionForm = null;
    public static $jci_TempHorizontalFormProcessor = false;

    public static function jclinit() {
        if (self::$jci_TempHorizontalFormProcessor) {
            return;
        }
        self::$jci_TempHorizontalFormProcessor = true;
    }

    public function initFields_TempHorizontalFormProcessor() {
        return $this;
    }
    public function jinit_TempHorizontalFormProcessor_1($scrollCurrentSelectionForm) {
        $this->jinit_Processor_0();
        $this->initFields_TempHorizontalFormProcessor();
        $this->scrollCurrentSelectionForm = $scrollCurrentSelectionForm;
        return $this;
    }
    public function process_0() {
        $this->scrollCurrentSelectionForm->processTempHorizontalForm_0();
        $this->scrollCurrentSelectionForm->processor = \org\allbinary\canvas\Processor::getInstance_0();
    }
}

\org\allbinary\graphics\form\TempHorizontalFormProcessor::jclinit();

