<?php
// Generated Code Do Not Modify
namespace org\allbinary\emulator\swt;

class SWTProcessorUtil extends \java\lang\Object_ {
    public $swtProcessor = null;
    public static $jci_SWTProcessorUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SWTProcessorUtil) {
            return;
        }
        self::$jci_SWTProcessorUtil = true;
        self::$instance = (new \org\allbinary\emulator\swt\SWTProcessorUtil())->jinit_SWTProcessorUtil_0();
    }

    public function initFields_SWTProcessorUtil() {
        $this->swtProcessor = \org\allbinary\emulator\swt\SWTProcessor::getInstance_0();
        return $this;
    }

    public function jinit_SWTProcessorUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_SWTProcessorUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\emulator\swt\SWTProcessorUtil::jclinit();

