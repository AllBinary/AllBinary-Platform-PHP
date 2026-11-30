<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class NullWaitGameRunnable extends \org\allbinary\game\displayable\canvas\GameRunnable {
    public static $jci_NullWaitGameRunnable = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NullWaitGameRunnable) {
            return;
        }
        self::$jci_NullWaitGameRunnable = true;
        self::$instance = (new \org\allbinary\game\displayable\canvas\NullWaitGameRunnable())->jinit_NullWaitGameRunnable_0();
    }

    public function initFields_NullWaitGameRunnable() {
        return $this;
    }

    public function jinit_NullWaitGameRunnable_0() {
        $this->jinit_GameRunnable_0();
        $this->initFields_NullWaitGameRunnable();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\displayable\canvas\NullWaitGameRunnable::jclinit();

