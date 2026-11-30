<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class ABStack extends \java\util\Stack {
    public static $jci_ABStack = false;

    public static function jclinit() {
        if (self::$jci_ABStack) {
            return;
        }
        self::$jci_ABStack = true;
    }

    public function initFields_ABStack() {
        return $this;
    }

    public function jinit_ABStack_0() {
        $this->jinit_Stack_0();
        $this->initFields_ABStack();
        return $this;
    }
}

\org\allbinary\util\ABStack::jclinit();

