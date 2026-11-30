<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\paint;

class OverScanColorFillPaintable extends \org\allbinary\game\paint\ColorFillPaintable {
    public static $jci_OverScanColorFillPaintable = false;

    public static function jclinit() {
        if (self::$jci_OverScanColorFillPaintable) {
            return;
        }
        self::$jci_OverScanColorFillPaintable = true;
    }

    public function initFields_OverScanColorFillPaintable() {
        return $this;
    }
    public function jinit_OverScanColorFillPaintable_1($basicColor) {
        $this->jinit_ColorFillPaintable_1($basicColor);
        $this->initFields_OverScanColorFillPaintable();
        return $this;
    }
    public function paint_1($graphics) {
        $graphics->setColor_1($this->colorP);
        $graphics->fillRect_4(\JR::i32(-$graphics->getClipX_0()), \JR::i32(-$graphics->getClipY_0()), \JR::i32($this->displayInfoSingleton->getLastWidth_0() + (\JR::i32($graphics->getClipX_0() * 2))), \JR::i32($this->displayInfoSingleton->getLastHeight_0() + (\JR::i32($graphics->getClipY_0() * 2))));
    }
}

\org\allbinary\game\paint\OverScanColorFillPaintable::jclinit();

