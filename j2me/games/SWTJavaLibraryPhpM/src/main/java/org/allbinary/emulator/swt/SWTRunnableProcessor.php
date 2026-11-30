<?php
// Generated Code Do Not Modify
namespace org\allbinary\emulator\swt;

class SWTRunnableProcessor extends \org\allbinary\emulator\swt\SWTProcessor {
    public static $jci_SWTRunnableProcessor = false;
    public static $instanceR = null;

    public static function jclinit() {
        if (self::$jci_SWTRunnableProcessor) {
            return;
        }
        self::$jci_SWTRunnableProcessor = true;
        self::$instanceR = (new \org\allbinary\emulator\swt\SWTRunnableProcessor())->jinit_SWTRunnableProcessor_0();
    }

    public function initFields_SWTRunnableProcessor() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceR;
    }
    public function jinit_SWTRunnableProcessor_0() {
        $this->jinit_SWTProcessor_0();
        $this->initFields_SWTRunnableProcessor();
        return $this;
    }
    public function process_1($display) {
        $this->runnable->run_0();
    }
}

\org\allbinary\emulator\swt\SWTRunnableProcessor::jclinit();

