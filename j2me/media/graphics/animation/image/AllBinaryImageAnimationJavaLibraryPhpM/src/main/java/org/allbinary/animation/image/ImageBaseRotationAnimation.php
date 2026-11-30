<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ImageBaseRotationAnimation extends \org\allbinary\animation\RotationAnimation {
    public $image = null;
    public $anchor = 0;
    public static $jci_ImageBaseRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_ImageBaseRotationAnimation) {
            return;
        }
        self::$jci_ImageBaseRotationAnimation = true;
    }

    public function initFields_ImageBaseRotationAnimation() {
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public function jinit_ImageBaseRotationAnimation_4($image, $angleInfo, $totalAngle, $animationBehavior) {
        $this->jinit_RotationAnimation_3($angleInfo, \org\allbinary\util\CircularIndexUtil::createInstance_1(\JR::idiv($totalAngle, $angleInfo->getAngleIncrementInfo_0()->getAngleIncrement_0())), $animationBehavior);
        $this->initFields_ImageBaseRotationAnimation();
        $this->image = $image;
        return $this;
    }
    public function getAnimationSize_0() {
        return $this->getSize_0();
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
    public function getWidth_0() {
        return $this->image->getWidth_0();
    }
    public function getHeight_0() {
        return $this->image->getHeight_0();
    }
    public function close_0() {
        \org\allbinary\DisposalUtil::getInstance_0()->disposeImage_1($this->image);
    }
    public function finalize_0() {
        \org\allbinary\DisposalUtil::getInstance_0()->disposeImage_1($this->image);
    }
}

\org\allbinary\animation\image\ImageBaseRotationAnimation::jclinit();

