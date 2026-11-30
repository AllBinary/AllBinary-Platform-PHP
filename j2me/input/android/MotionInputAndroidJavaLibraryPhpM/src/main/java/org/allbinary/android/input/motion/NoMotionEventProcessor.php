<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion;

class NoMotionEventProcessor extends \org\allbinary\android\input\motion\MotionEventProcessor {
    public static $jci_NoMotionEventProcessor = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_NoMotionEventProcessor) {
            return;
        }
        self::$jci_NoMotionEventProcessor = true;
        self::$SINGLETON = (new \org\allbinary\android\input\motion\MotionEventProcessor())->jinit_MotionEventProcessor_0();
    }

    public function initFields_NoMotionEventProcessor() {
        return $this;
    }

    public function jinit_NoMotionEventProcessor_0() {
        $this->jinit_MotionEventProcessor_0();
        $this->initFields_NoMotionEventProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\android\input\motion\NoMotionEventProcessor::jclinit();

