<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class NullPriorityRunnable extends \java\lang\Object_ implements \org\allbinary\thread\PriorityRunnable {
    public static $jci_NullPriorityRunnable = false;

    public static function jclinit() {
        if (self::$jci_NullPriorityRunnable) {
            return;
        }
        self::$jci_NullPriorityRunnable = true;
    }

    public function initFields_NullPriorityRunnable() {
        return $this;
    }

    public function jinit_NullPriorityRunnable_0() {
        $this->jinit_Object_0();
        $this->initFields_NullPriorityRunnable();
        return $this;
    }
    public function getPriority_0() {
        return 0;
    }
    public function isDone_0() {
        return true;
    }
    public function reset_0() {
    }
    public function run_0() {
    }
}

\org\allbinary\thread\NullPriorityRunnable::jclinit();

