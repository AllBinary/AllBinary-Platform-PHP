<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class NullABRunnable extends \org\allbinary\thread\ABRunnable {
    public static $jci_NullABRunnable = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NullABRunnable) {
            return;
        }
        self::$jci_NullABRunnable = true;
        self::$instance = (new \org\allbinary\thread\NullABRunnable())->jinit_NullABRunnable_0();
    }

    public function initFields_NullABRunnable() {
        return $this;
    }

    public function jinit_NullABRunnable_0() {
        $this->jinit_ABRunnable_0();
        $this->initFields_NullABRunnable();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function isRunning_0() {
        return false;
    }
}

\org\allbinary\thread\NullABRunnable::jclinit();

