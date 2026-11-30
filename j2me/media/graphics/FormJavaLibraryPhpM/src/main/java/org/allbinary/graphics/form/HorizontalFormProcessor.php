<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class HorizontalFormProcessor extends \org\allbinary\canvas\Processor {
    public $scrollCurrentSelectionForm = null;
    public static $jci_HorizontalFormProcessor = false;

    public static function jclinit() {
        if (self::$jci_HorizontalFormProcessor) {
            return;
        }
        self::$jci_HorizontalFormProcessor = true;
    }

    public function initFields_HorizontalFormProcessor() {
        return $this;
    }
    public function jinit_HorizontalFormProcessor_1($scrollCurrentSelectionForm) {
        $this->jinit_Processor_0();
        $this->initFields_HorizontalFormProcessor();
        $this->scrollCurrentSelectionForm = $scrollCurrentSelectionForm;
        return $this;
    }
    public function process_0() {
        $this->scrollCurrentSelectionForm->processHorizontalForm_0();
        $this->scrollCurrentSelectionForm->processor = \org\allbinary\canvas\Processor::getInstance_0();
    }
}

\org\allbinary\graphics\form\HorizontalFormProcessor::jclinit();

