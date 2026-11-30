<?php
// Generated Code Do Not Modify
namespace org\allbinary\midlet;

class MidletExitProcessor extends \org\allbinary\canvas\Processor {
    public $midlet = null;
    public static $jci_MidletExitProcessor = false;

    public static function jclinit() {
        if (self::$jci_MidletExitProcessor) {
            return;
        }
        self::$jci_MidletExitProcessor = true;
    }

    public function initFields_MidletExitProcessor() {
        return $this;
    }
    public function jinit_MidletExitProcessor_1($midlet) {
        $this->jinit_Processor_0();
        $this->initFields_MidletExitProcessor();
        $this->midlet = $midlet;
        return $this;
    }
    public function process_0() {
        \java\lang\System::exit_1(0);
    }
}

\org\allbinary\midlet\MidletExitProcessor::jclinit();

