<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\item;

class RTSLayerTextAnimation extends \org\allbinary\animation\Animation implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $image = null;
    public $text = null;
    public $myFontProcessor = null;
    public $fontHeight = 0;
    public static $jci_RTSLayerTextAnimation = false;

    public static function jclinit() {
        if (self::$jci_RTSLayerTextAnimation) {
            return;
        }
        self::$jci_RTSLayerTextAnimation = true;
    }

    public function initFields_RTSLayerTextAnimation() {
        $this->myFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->fontHeight = 0;
        return $this;
    }
    public function jinit_RTSLayerTextAnimation_2($text, $image) {
        $this->jinit_Animation_0();
        $this->initFields_RTSLayerTextAnimation();
        $this->text = $text;
        $this->image = $image;
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->fontHeight = $font->getHeight_0();
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->myFontProcessor->process_1($graphics);
        parent::paintXY_3($graphics, $x, $y);
        $adjustedCostY = \JR::i32($this->image->getHeight_0() - $this->fontHeight);
        $graphics->drawString_4($this->text, $x, \JR::i32($y + $adjustedCostY), 0);
    }
}

\org\allbinary\game\layer\item\RTSLayerTextAnimation::jclinit();

