<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class TweenedImageAnimation extends \org\allbinary\animation\IndexedAnimation {
    public $image = null;
    public $dx = 0;
    public $dy = 0;
    public $totalFrames = 0;
    public $circularIndexUtil = null;
    public $anchor = 0;
    public static $jci_TweenedImageAnimation = false;

    public static function jclinit() {
        if (self::$jci_TweenedImageAnimation) {
            return;
        }
        self::$jci_TweenedImageAnimation = true;
    }

    public function initFields_TweenedImageAnimation() {
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public function jinit_TweenedImageAnimation_5($image, $dx, $dy, $totalFrames, $animationBehavior) {
        $this->jinit_IndexedAnimation_1($animationBehavior);
        $this->initFields_TweenedImageAnimation();
        $this->image = $image;
        $this->dx = $dx;
        $this->dy = $dy;
        $this->totalFrames = $totalFrames;
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstance_1($this->totalFrames);
        return $this;
    }
    public function getAnimationSize_0() {
        return $this->getSize_0();
    }
    public function nextFrame_0() {
        $this->circularIndexUtil->next_0();
    }
    public function previousFrame_0() {
        $this->circularIndexUtil->previous_0();
    }
    public function setFrame_1($index) {
        $this->circularIndexUtil->setIndex_1($index);
    }
    public function getFrame_0() {
        return $this->circularIndexUtil->getIndex_0();
    }
    public function getSize_0() {
        return $this->totalFrames;
    }
    public function setSequence_1($sequence) {
    }
    public function getSequence_0() {
        return \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0();
    }
    public function paintXY_3($graphics, $x, $y) {
        $frame = $this->getFrame_0();
        $currentX = \JR::i32($this->dx * $frame);
        $currentY = \JR::i32($this->dy * $frame);
        $graphics->drawImage_4($this->image, \JR::i32($x + $currentX), \JR::i32($y + $currentY), $this->anchor);
    }
    public function close_0() {
        \org\allbinary\DisposalUtil::getInstance_0()->disposeImage_1($this->image);
    }
    public function finalize_0() {
        \org\allbinary\DisposalUtil::getInstance_0()->disposeImage_1($this->image);
    }
}

\org\allbinary\animation\image\TweenedImageAnimation::jclinit();

