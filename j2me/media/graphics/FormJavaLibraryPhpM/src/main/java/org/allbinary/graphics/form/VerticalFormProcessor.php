<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class VerticalFormProcessor extends \org\allbinary\canvas\Processor {
    public $scrollCurrentSelectionForm = null;
    public static $jci_VerticalFormProcessor = false;

    public static function jclinit() {
        if (self::$jci_VerticalFormProcessor) {
            return;
        }
        self::$jci_VerticalFormProcessor = true;
    }

    public function initFields_VerticalFormProcessor() {
        return $this;
    }
    public function jinit_VerticalFormProcessor_1($scrollCurrentSelectionForm) {
        $this->jinit_Processor_0();
        $this->initFields_VerticalFormProcessor();
        $this->scrollCurrentSelectionForm = $scrollCurrentSelectionForm;
        return $this;
    }
    public function process_0() {
        $this->scrollCurrentSelectionForm->processVerticalForm_0();
        $this->scrollCurrentSelectionForm->processor = \org\allbinary\canvas\Processor::getInstance_0();
    }
}

\org\allbinary\graphics\form\VerticalFormProcessor::jclinit();

