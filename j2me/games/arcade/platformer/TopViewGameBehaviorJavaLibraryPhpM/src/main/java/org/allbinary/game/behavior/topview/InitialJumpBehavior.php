<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\behavior\topview;

class InitialJumpBehavior extends \java\lang\Object_ {
    public static $jci_InitialJumpBehavior = false;

    public static function jclinit() {
        if (self::$jci_InitialJumpBehavior) {
            return;
        }
        self::$jci_InitialJumpBehavior = true;
    }

    public function initFields_InitialJumpBehavior() {
        return $this;
    }

    public function jinit_InitialJumpBehavior_0() {
        $this->jinit_Object_0();
        $this->initFields_InitialJumpBehavior();
        return $this;
    }
    public function process_0() {
    }
}

\org\allbinary\game\behavior\topview\InitialJumpBehavior::jclinit();

