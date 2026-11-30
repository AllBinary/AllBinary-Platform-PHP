<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable\screen;

class AboutCommandProcessor extends \java\lang\Object_ {
    public static $jci_AboutCommandProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AboutCommandProcessor) {
            return;
        }
        self::$jci_AboutCommandProcessor = true;
        self::$instance = (new \org\allbinary\graphics\displayable\screen\AboutCommandProcessor())->jinit_AboutCommandProcessor_0();
    }

    public function initFields_AboutCommandProcessor() {
        return $this;
    }

    public function jinit_AboutCommandProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_AboutCommandProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function process_3($midletCommandListener, $command, $canvas) {
        $midletCommandListener->commandAction_2($command, $canvas);
    }
}

\org\allbinary\graphics\displayable\screen\AboutCommandProcessor::jclinit();

