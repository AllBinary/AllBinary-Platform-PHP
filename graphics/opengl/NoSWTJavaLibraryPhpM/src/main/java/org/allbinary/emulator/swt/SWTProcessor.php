<?php
// Generated Code Do Not Modify
namespace org\allbinary\emulator\swt;

class SWTProcessor extends \java\lang\Object_ {
    public $runnable = null;
    public static $jci_SWTProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SWTProcessor) {
            return;
        }
        self::$jci_SWTProcessor = true;
        self::$instance = (new \org\allbinary\emulator\swt\SWTProcessor())->jinit_SWTProcessor_0();
    }

    public function initFields_SWTProcessor() {
        $this->runnable = \org\allbinary\thread\NullRunnable::getInstance_0();
        return $this;
    }

    public function jinit_SWTProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_SWTProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function process_1($display) {
        $display->sleep_0();
    }
}

\org\allbinary\emulator\swt\SWTProcessor::jclinit();

