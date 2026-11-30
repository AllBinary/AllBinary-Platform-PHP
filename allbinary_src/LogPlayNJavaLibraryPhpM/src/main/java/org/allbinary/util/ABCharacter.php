<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class ABCharacter extends \java\lang\Object_ {
    public static $jci_ABCharacter = false;

    public static function jclinit() {
        if (self::$jci_ABCharacter) {
            return;
        }
        self::$jci_ABCharacter = true;
    }

    public function initFields_ABCharacter() {
        return $this;
    }

    public function jinit_ABCharacter_0() {
        $this->jinit_Object_0();
        $this->initFields_ABCharacter();
        return $this;
    }
    public static function toString_1($ch) {
        return \java\lang\Character::toString_1($ch);
    }
}

\org\allbinary\util\ABCharacter::jclinit();

