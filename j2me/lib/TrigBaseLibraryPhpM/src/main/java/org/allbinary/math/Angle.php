<?php
// Generated Code Do Not Modify
namespace org\allbinary\math;

class Angle extends \java\lang\Object_ {
    public $value = 0;
    public static $jci_Angle = false;

    public static function jclinit() {
        if (self::$jci_Angle) {
            return;
        }
        self::$jci_Angle = true;
    }

    public function initFields_Angle() {
        return $this;
    }
    public function jinit_Angle_1($angle) {
        $this->jinit_Object_0();
        $this->initFields_Angle();
        $this->value = $angle;
        return $this;
    }
    public function getValue_0() {
        return $this->value;
    }
}

\org\allbinary\math\Angle::jclinit();

