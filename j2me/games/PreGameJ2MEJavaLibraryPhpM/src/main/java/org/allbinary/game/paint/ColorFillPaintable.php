<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\paint;

class ColorFillPaintable extends \org\allbinary\game\paint\ColorFillBasePaintable {
    public $displayInfoSingleton = null;
    public static $jci_ColorFillPaintable = false;

    public static function jclinit() {
        if (self::$jci_ColorFillPaintable) {
            return;
        }
        self::$jci_ColorFillPaintable = true;
    }

    public function initFields_ColorFillPaintable() {
        $this->displayInfoSingleton = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        return $this;
    }
    public function jinit_ColorFillPaintable_1($basicColor) {
        $this->jinit_ColorFillBasePaintable_1($basicColor);
        $this->initFields_ColorFillPaintable();
        return $this;
    }
    public function paint_1($graphics) {
        $graphics->setColor_1($this->colorP);
        $graphics->fillRect_4(0, 0, $this->displayInfoSingleton->getLastWidth_0(), $this->displayInfoSingleton->getLastHeight_0());
    }
}

\org\allbinary\game\paint\ColorFillPaintable::jclinit();

