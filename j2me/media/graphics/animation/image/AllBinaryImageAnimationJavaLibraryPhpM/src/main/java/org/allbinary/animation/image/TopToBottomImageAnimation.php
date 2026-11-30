<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class TopToBottomImageAnimation extends \org\allbinary\animation\image\ImageSegmentAnimation {
    public $currentHeight = 0;
    public $anchor = 0;
    public static $jci_TopToBottomImageAnimation = false;

    public static function jclinit() {
        if (self::$jci_TopToBottomImageAnimation) {
            return;
        }
        self::$jci_TopToBottomImageAnimation = true;
    }

    public function initFields_TopToBottomImageAnimation() {
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public function jinit_TopToBottomImageAnimation_3($image, $sequenceArray, $animationBehavior) {
        $this->jinit_ImageSegmentAnimation_3($image, $sequenceArray, $animationBehavior);
        $this->initFields_TopToBottomImageAnimation();
        $this->currentHeight = 0;
        if (($this->getSequence_0()[0] == -1)) {
            $this->setFrame_1(\JR::i32($this->getSize_0() - 1));
        }
        return $this;
    }
    public function nextFrame_0() {
        if (($this->getSequence_0()[0] == -1)) {
            parent::previousFrame_0();
        } else {
            parent::nextFrame_0();
        }
        $this->update_0();
    }
    public function previousFrame_0() {
        if (($this->getSequence_0()[0] == -1)) {
            parent::nextFrame_0();
        } else {
            parent::previousFrame_0();
        }
        $this->update_0();
    }
    public function setFrame_1($index) {
        parent::setFrame_1($index);
        $this->update_0();
    }
    public function update_0() {
        $this->currentHeight = \JR::idiv(\JR::i32($this->getDrawHeight_0() * $this->getFrame_0()), $this->getSize_0());
    }
    public function paintXY_3($graphics, $x, $y) {
        $graphics->drawRegion_9($this->getImage_0(), $this->getStartX_0(), $this->getStartY_0(), $this->getDrawWidth_0(), $this->currentHeight, \javax\microedition\lcdui\game\Sprite::$TRANS_NONE, $x, $y, $this->anchor);
    }
}

\org\allbinary\animation\image\TopToBottomImageAnimation::jclinit();

