<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable\screen;

class DisplayPointScalar extends \java\lang\Object_ {
    public static $jci_DisplayPointScalar = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DisplayPointScalar) {
            return;
        }
        self::$jci_DisplayPointScalar = true;
        self::$instance = (new \org\allbinary\graphics\displayable\screen\DisplayPointScalar())->jinit_DisplayPointScalar_0();
    }

    public function initFields_DisplayPointScalar() {
        return $this;
    }

    public function jinit_DisplayPointScalar_0() {
        $this->jinit_Object_0();
        $this->initFields_DisplayPointScalar();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function processX_1($value) {
        return $value;
    }
    public function processY_1($value) {
        return $value;
    }
    public function process_1($point) {
        return $point;
    }
}

\org\allbinary\graphics\displayable\screen\DisplayPointScalar::jclinit();

