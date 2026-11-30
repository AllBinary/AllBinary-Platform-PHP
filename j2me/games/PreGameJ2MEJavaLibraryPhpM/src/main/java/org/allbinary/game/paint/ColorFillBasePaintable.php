<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\paint;

class ColorFillBasePaintable extends \org\allbinary\graphics\paint\Paintable implements \org\allbinary\graphics\color\ColorCompositeInterface {
    public $basicColor = null;
    public $colorP = 0;
    public static $jci_ColorFillBasePaintable = false;

    public static function jclinit() {
        if (self::$jci_ColorFillBasePaintable) {
            return;
        }
        self::$jci_ColorFillBasePaintable = true;
    }

    public function initFields_ColorFillBasePaintable() {
        $this->basicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE;
        return $this;
    }
    public function jinit_ColorFillBasePaintable_1($basicColor) {
        $this->jinit_Paintable_0();
        $this->initFields_ColorFillBasePaintable();
        $this->setBasicColorP_1($basicColor);
        return $this;
    }
    public function setBasicColorP_1($basicColor) {
        $this->basicColor = $basicColor;
        $this->setColor_1($this->getBasicColorP_0()->intValue_0());
    }
    public function getBasicColorP_0() {
        return $this->basicColor;
    }
    public function getColor_0() {
        return $this->colorP;
    }
    public function setColor_1($color) {
        $this->colorP = $color;
    }
    public function paint_1($graphics) {
    }
}

\org\allbinary\game\paint\ColorFillBasePaintable::jclinit();

