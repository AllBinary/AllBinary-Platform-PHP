<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable\screen;

class ScreenRepaintProcessor extends \org\allbinary\canvas\Processor {
    public $displayable = null;
    public static $jci_ScreenRepaintProcessor = false;

    public static function jclinit() {
        if (self::$jci_ScreenRepaintProcessor) {
            return;
        }
        self::$jci_ScreenRepaintProcessor = true;
    }

    public function initFields_ScreenRepaintProcessor() {
        return $this;
    }
    public function jinit_ScreenRepaintProcessor_1($displayable) {
        $this->jinit_Processor_0();
        $this->initFields_ScreenRepaintProcessor();
        $this->displayable = $displayable;
        return $this;
    }
    public function process_0() {
        \org\allbinary\graphics\displayable\screen\ScreenRepaintUtil::repaint_1($this->displayable);
    }
}

\org\allbinary\graphics\displayable\screen\ScreenRepaintProcessor::jclinit();

