<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class NullRunnable extends \org\allbinary\thread\ARunnable {
    public static $jci_NullRunnable = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NullRunnable) {
            return;
        }
        self::$jci_NullRunnable = true;
        self::$instance = (new \org\allbinary\thread\NullRunnable())->jinit_NullRunnable_0();
    }

    public function initFields_NullRunnable() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_NullRunnable_0() {
        $this->jinit_ARunnable_0();
        $this->initFields_NullRunnable();
        return $this;
    }
}

\org\allbinary\thread\NullRunnable::jclinit();

