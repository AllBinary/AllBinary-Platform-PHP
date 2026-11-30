<?php
// Generated Code Do Not Modify
namespace org\allbinary\math;

class NamedAngle extends \org\allbinary\math\Angle {
    public $name = null;
    public static $jci_NamedAngle = false;

    public static function jclinit() {
        if (self::$jci_NamedAngle) {
            return;
        }
        self::$jci_NamedAngle = true;
    }

    public function initFields_NamedAngle() {
        return $this;
    }
    public function jinit_NamedAngle_2($angle, $name) {
        $this->jinit_Angle_1($angle);
        $this->initFields_NamedAngle();
        $this->name = $name;
        return $this;
    }
}

\org\allbinary\math\NamedAngle::jclinit();

