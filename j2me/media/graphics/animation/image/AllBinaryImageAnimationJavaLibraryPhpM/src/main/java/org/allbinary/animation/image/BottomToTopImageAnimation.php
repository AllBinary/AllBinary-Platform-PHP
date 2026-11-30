<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class BottomToTopImageAnimation extends \org\allbinary\animation\image\ImageSegmentAnimation {
    public $startHeight = 0;
    public $currentHeight = 0;
    public $anchor = 0;
    public static $jci_BottomToTopImageAnimation = false;

    public static function jclinit() {
        if (self::$jci_BottomToTopImageAnimation) {
            return;
        }
        self::$jci_BottomToTopImageAnimation = true;
    }

    public function initFields_BottomToTopImageAnimation() {
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public function jinit_BottomToTopImageAnimation_2($image, $animationBehavior) {
        $this->jinit_ImageSegmentAnimation_3($image, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $animationBehavior);
        $this->initFields_BottomToTopImageAnimation();
        $this->setFrame_1(\JR::i32($this->getSize_0() - 1));
        return $this;
    }
    public function nextFrame_0() {
        parent::previousFrame_0();
        $this->update_0();
    }
    public function previousFrame_0() {
        parent::nextFrame_0();
        $this->update_0();
    }
    public function setFrame_1($index) {
        parent::setFrame_1($index);
        $this->update_0();
    }
    public function update_0() {
        $this->startHeight = \JR::idiv(\JR::i32($this->getDrawHeight_0() * $this->getFrame_0()), $this->getSize_0());
        $this->currentHeight = \JR::i32($this->getDrawHeight_0() - $this->startHeight);
    }
    public function paintXY_3($graphics, $x, $y) {
        $graphics->drawRegion_9($this->getImage_0(), $this->getStartX_0(), $this->startHeight, $this->getDrawWidth_0(), $this->currentHeight, \javax\microedition\lcdui\game\Sprite::$TRANS_NONE, $x, \JR::i32($y + $this->startHeight), $this->anchor);
    }
}

\org\allbinary\animation\image\BottomToTopImageAnimation::jclinit();

