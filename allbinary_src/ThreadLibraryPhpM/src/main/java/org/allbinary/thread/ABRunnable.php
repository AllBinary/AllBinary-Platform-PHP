<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class ABRunnable extends \java\lang\Object_ implements \org\allbinary\thread\RunnableInterface {
    public $running = false;
    public static $jci_ABRunnable = false;

    public static function jclinit() {
        if (self::$jci_ABRunnable) {
            return;
        }
        self::$jci_ABRunnable = true;
    }

    public function initFields_ABRunnable() {
        $this->running = false;
        return $this;
    }

    public function jinit_ABRunnable_0() {
        $this->jinit_Object_0();
        $this->initFields_ABRunnable();
        return $this;
    }
    public function setThread_1($thread) {
    }
    public function isRunning_0() {
        return $this->running;
    }
    public function setRunning_1($running) {
        $this->running = $running;
    }
    public function run_0() {
    }
    public function getType_0() {
        return -1;
    }
}

\org\allbinary\thread\ABRunnable::jclinit();

