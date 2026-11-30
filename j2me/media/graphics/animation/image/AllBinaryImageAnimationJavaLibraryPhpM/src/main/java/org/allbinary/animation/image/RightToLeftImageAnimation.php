<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class RightToLeftImageAnimation extends \org\allbinary\animation\image\ImageSegmentAnimation {
    public $startWidth = 0;
    public $currentWidth = 0;
    public $anchor = 0;
    public static $jci_RightToLeftImageAnimation = false;

    public static function jclinit() {
        if (self::$jci_RightToLeftImageAnimation) {
            return;
        }
        self::$jci_RightToLeftImageAnimation = true;
    }

    public function initFields_RightToLeftImageAnimation() {
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public function jinit_RightToLeftImageAnimation_2($image, $animationBehavior) {
        $this->jinit_ImageSegmentAnimation_3($image, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $animationBehavior);
        $this->initFields_RightToLeftImageAnimation();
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
        $this->startWidth = \JR::idiv(\JR::i32($this->getDrawWidth_0() * $this->getFrame_0()), $this->getSize_0());
        $this->currentWidth = \JR::i32($this->getDrawWidth_0() - $this->startWidth);
    }
    public function paintXY_3($graphics, $x, $y) {
        $graphics->drawRegion_9($this->getImage_0(), $this->startWidth, $this->getStartY_0(), $this->currentWidth, $this->getDrawHeight_0(), \javax\microedition\lcdui\game\Sprite::$TRANS_NONE, \JR::i32($x + $this->startWidth), $y, $this->anchor);
    }
}

\org\allbinary\animation\image\RightToLeftImageAnimation::jclinit();

