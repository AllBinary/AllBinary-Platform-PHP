<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ImageAnimation extends \org\allbinary\animation\IndexedAnimation {
    public $image = null;
    public $anchor = 0;
    public static $jci_ImageAnimation = false;

    public static function jclinit() {
        if (self::$jci_ImageAnimation) {
            return;
        }
        self::$jci_ImageAnimation = true;
    }

    public function initFields_ImageAnimation() {
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public function jinit_ImageAnimation_2($image, $animationBehavior) {
        $this->jinit_IndexedAnimation_1($animationBehavior);
        $this->initFields_ImageAnimation();
        $this->image = $image;
        return $this;
    }
    public function getAnimationSize_0() {
        return $this->getSize_0();
    }
    public function nextFrame_0() {
    }
    public function previousFrame_0() {
    }
    public function setFrame_1($index) {
    }
    public function getFrame_0() {
        return 0;
    }
    public function getSize_0() {
        return 1;
    }
    public function setSequence_1($sequence) {
    }
    public function getSequence_0() {
        return \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0();
    }
    public function paintXY_3($graphics, $x, $y) {
        $graphics->drawImage_4($this->image, $x, $y, $this->anchor);
    }
    public function getImage_0() {
        return $this->image;
    }
    public function close_0() {
        \org\allbinary\DisposalUtil::getInstance_0()->disposeImage_1($this->image);
    }
    public function finalize_0() {
        \org\allbinary\DisposalUtil::getInstance_0()->disposeImage_1($this->image);
    }
}

\org\allbinary\animation\image\ImageAnimation::jclinit();

