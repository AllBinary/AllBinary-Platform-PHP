<?php
// Generated Code Do Not Modify
namespace org\allbinary\emulator;

class InitEmulatorFactory extends \java\lang\Object_ {
    public $initEmulator = false;
    public static $jci_InitEmulatorFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InitEmulatorFactory) {
            return;
        }
        self::$jci_InitEmulatorFactory = true;
        self::$instance = (new \org\allbinary\emulator\InitEmulatorFactory())->jinit_InitEmulatorFactory_0();
    }

    public function initFields_InitEmulatorFactory() {
        $this->initEmulator = false;
        return $this;
    }

    public function jinit_InitEmulatorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InitEmulatorFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function setInitEmulator_1($initEmulator) {
        $this->initEmulator = $initEmulator;
    }
    public function isInitEmulator_0() {
        return $this->initEmulator;
    }
}

\org\allbinary\emulator\InitEmulatorFactory::jclinit();

