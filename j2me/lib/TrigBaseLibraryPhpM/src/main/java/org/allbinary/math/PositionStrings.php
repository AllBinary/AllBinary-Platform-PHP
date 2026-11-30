<?php
// Generated Code Do Not Modify
namespace org\allbinary\math;

class PositionStrings extends \java\lang\Object_ {
    public $X = null;
    public $Y = null;
    public $X_LABEL = null;
    public $Y_LABEL = null;
    public $Z_LABEL = null;
    public $DX_LABEL = null;
    public $DY_LABEL = null;
    public $DZ_LABEL = null;
    public static $jci_PositionStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PositionStrings) {
            return;
        }
        self::$jci_PositionStrings = true;
        self::$instance = (new \org\allbinary\math\PositionStrings())->jinit_PositionStrings_0();
    }

    public function initFields_PositionStrings() {
        $this->X = 'x';
        $this->Y = 'y';
        $this->X_LABEL = 'x: ';
        $this->Y_LABEL = 'y: ';
        $this->Z_LABEL = 'z: ';
        $this->DX_LABEL = 'dx: ';
        $this->DY_LABEL = 'dy: ';
        $this->DZ_LABEL = 'dz: ';
        return $this;
    }

    public function jinit_PositionStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_PositionStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\math\PositionStrings::jclinit();

