<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class GameRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
    public $WAIT = 0;
    public $FAST = 0;
    public $waitInMillis = 0;
    public static $jci_GameRunnable = false;

    public static function jclinit() {
        if (self::$jci_GameRunnable) {
            return;
        }
        self::$jci_GameRunnable = true;
    }

    public function initFields_GameRunnable() {
        $this->WAIT = 240;
        $this->FAST = 60;
        $this->waitInMillis = $this->WAIT;
        return $this;
    }
    public function jinit_GameRunnable_0() {
        $this->jinit_Object_0();
        $this->initFields_GameRunnable();
        return $this;
    }
    public function run_0() {
        \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0()->process_0();
    }
    public function processLoopSleep_0() {
        \java\lang\Thread::sleep_1($this->waitInMillis);
    }
}

\org\allbinary\game\displayable\canvas\GameRunnable::jclinit();

