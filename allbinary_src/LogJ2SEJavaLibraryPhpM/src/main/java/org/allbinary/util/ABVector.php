<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class ABVector extends \java\util\Vector {
    public static $jci_ABVector = false;

    public static function jclinit() {
        if (self::$jci_ABVector) {
            return;
        }
        self::$jci_ABVector = true;
    }

    public function initFields_ABVector() {
        return $this;
    }

    public function jinit_ABVector_0() {
        $this->jinit_Vector_0();
        $this->initFields_ABVector();
        return $this;
    }
}

\org\allbinary\util\ABVector::jclinit();

