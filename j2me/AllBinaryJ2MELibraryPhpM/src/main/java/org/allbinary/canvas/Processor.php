<?php
// Generated Code Do Not Modify
namespace org\allbinary\canvas;

class Processor extends \java\lang\Object_ {
    public static $jci_Processor = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_Processor) {
            return;
        }
        self::$jci_Processor = true;
        self::$SINGLETON = (new \org\allbinary\canvas\Processor())->jinit_Processor_0();
    }

    public function initFields_Processor() {
        return $this;
    }

    public function jinit_Processor_0() {
        $this->jinit_Object_0();
        $this->initFields_Processor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function process_0() {
    }
    public function processt_1($timeDelta) {
    }
}

\org\allbinary\canvas\Processor::jclinit();

