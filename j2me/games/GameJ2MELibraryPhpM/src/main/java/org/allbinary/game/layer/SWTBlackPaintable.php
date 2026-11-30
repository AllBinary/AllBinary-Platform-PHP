<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class SWTBlackPaintable extends \org\allbinary\graphics\paint\Paintable {
    public $basicSetColorUtil = null;
    public $BLACK = null;
    public static $jci_SWTBlackPaintable = false;

    public static function jclinit() {
        if (self::$jci_SWTBlackPaintable) {
            return;
        }
        self::$jci_SWTBlackPaintable = true;
    }

    public function initFields_SWTBlackPaintable() {
        $this->basicSetColorUtil = \org\allbinary\graphics\color\BasicColorSetUtil::getInstance_0();
        $this->BLACK = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLACK;
        return $this;
    }

    public function jinit_SWTBlackPaintable_0() {
        $this->jinit_Paintable_0();
        $this->initFields_SWTBlackPaintable();
        return $this;
    }
    public function paint_1($graphics) {
        $this->basicSetColorUtil->setBasicColorP_2($graphics, $this->BLACK);
    }
}

\org\allbinary\game\layer\SWTBlackPaintable::jclinit();

