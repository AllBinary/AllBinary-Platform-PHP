<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math;

class J2SEMath extends \java\lang\Object_ {
    public static $jci_J2SEMath = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_J2SEMath) {
            return;
        }
        self::$jci_J2SEMath = true;
        self::$instance = (new \org\allbinary\logic\math\J2SEMath())->jinit_J2SEMath_0();
    }

    public function initFields_J2SEMath() {
        return $this;
    }

    public function jinit_J2SEMath_0() {
        $this->jinit_Object_0();
        $this->initFields_J2SEMath();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function round_1($value) {
        return \java\lang\Math::round_1($value);
    }
    public function abs_1($value) {
        return ((($value < 0.0)) ? (-$value) : $value);
    }
    public function absdouble_1($value) {
        return ((($value < 0.0)) ? (-$value) : $value);
    }
}

\org\allbinary\logic\math\J2SEMath::jclinit();

