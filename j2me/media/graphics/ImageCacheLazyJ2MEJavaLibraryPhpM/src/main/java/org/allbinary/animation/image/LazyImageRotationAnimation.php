<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class LazyImageRotationAnimation extends \org\allbinary\animation\RotationAnimation {
    public $logUtil = null;
    public $layoutIndex = 0;
    public $instanceId = 0;
    public $animationInterfaceFactoryInterface = null;
    public $NULL_INDEX_ANIMATION = null;
    public $animation = null;
    public $scaleProperties = null;
    public static $jci_LazyImageRotationAnimation = false;
    public static $SET_REAL_ANIMATION = 'setRealAnimation';

    public static function jclinit() {
        if (self::$jci_LazyImageRotationAnimation) {
            return;
        }
        self::$jci_LazyImageRotationAnimation = true;
    }

    public function initFields_LazyImageRotationAnimation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->scaleProperties = \org\allbinary\media\ScaleProperties::$instance;
        return $this;
    }
    public function jinit_LazyImageRotationAnimation_5($layoutIndex, $instanceId, $scaleProperties, $animationInterfaceFactoryInterface, $animationBehavior) {
        $this->jinit_RotationAnimation_3(\org\allbinary\math\AngleInfo::getInstance_1(\org\allbinary\math\AngleFactory::getInstance_0()->QUARTER_TOTAL_ANGLE), \org\allbinary\util\CircularIndexUtil::createInstance_1(4), $animationBehavior);
        $this->initFields_LazyImageRotationAnimation();
        $this->layoutIndex = $layoutIndex;
        $this->instanceId = $instanceId;
        $this->animationInterfaceFactoryInterface = $animationInterfaceFactoryInterface;
        $imageCache = \org\allbinary\image\ImageCacheFactory::getInstance_0();
        $imageCache->add_1($this);
        $this->scaleProperties = $scaleProperties;
        $this->NULL_INDEX_ANIMATION = \org\allbinary\animation\NullRotationAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
        
        $this->animation = \JR::capture(new \org\allbinary\animation\image\LazyImageRotationAnimation_ActualRotationAnimation(), ['animationBehavior' => $animationBehavior, 'jouter' => $this])->jinit_LazyImageRotationAnimation_ActualRotationAnimation_1($this);
        return $this;
    }
    public function setRealAnimation_0() {
        try {
            $animation = $this->animation;
            $this->animationInterfaceFactoryInterface->setInitialScale_1($this->scaleProperties);
            $this->animation = $this->animationInterfaceFactoryInterface->getInstance_1($this->instanceId);
            $this->animation->setState_1($animation);
        } catch (\Throwable $jxN77303) {
            $jcN77303 = \JR::caught($jxN77303);
            if (($jcN77303 instanceof \java\lang\Exception)) {
                $e = $jcN77303;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, self::$SET_REAL_ANIMATION, $e);
            } else {
                throw $jxN77303;
            }
        }
    }
    public function setScale_2($scaleX, $scaleY) {
        $this->animation->setScale_2($scaleX, $scaleY);
    }
    public function getAnimationBehavior_0() {
        return $this->animation->getAnimationBehavior_0();
    }
    public function set_1($gl) {
        $this->animation->set_1($gl);
    }
    public function setAlpha_1($alpha) {
        $this->animation->setAlpha_1($alpha);
    }
    public function setDx_1($dx) {
        $this->animation->setDx_1($dx);
    }
    public function setDy_1($dy) {
        $this->animation->setDy_1($dy);
    }
    public function setMaxScale_2($maxScaleX, $maxScaleY) {
        $this->animation->setMaxScale_2($maxScaleX, $maxScaleY);
    }
    public function nextRotation_0() {
        $rotationAnimation = ($this->animation);
        $rotationAnimation->nextRotation_0();
    }
    public function previousRotation_0() {
        $rotationAnimation = ($this->animation);
        $rotationAnimation->previousRotation_0();
    }
    public function nextRotationX_0() {
        $rotationAnimation = ($this->animation);
        $rotationAnimation->nextRotationX_0();
    }
    public function previousRotationX_0() {
        $rotationAnimation = ($this->animation);
        $rotationAnimation->previousRotationX_0();
    }
    public function nextRotationZ_0() {
        $rotationAnimation = ($this->animation);
        $rotationAnimation->nextRotationZ_0();
    }
    public function previousRotationZ_0() {
        $rotationAnimation = ($this->animation);
        $rotationAnimation->previousRotationZ_0();
    }
    public function changeBasicColor_1($basicColor) {
        $this->animation->changeBasicColor_1($basicColor);
    }
    public function getBasicColorP_0() {
        return $this->animation->getBasicColorP_0();
    }
    public function getChangeBasicColor_0() {
        return $this->animation->getChangeBasicColor_0();
    }
    public function getChangeColor_0() {
        return $this->animation->getChangeColor_0();
    }
    public function getColor_0() {
        return $this->animation->getColor_0();
    }
    public function getDx_0() {
        return $this->animation->getDx_0();
    }
    public function getDy_0() {
        return $this->animation->getDy_0();
    }
    public function isThreed_0() {
        return $this->animation->isThreed_0();
    }
    public function nextFrame_0() {
        $this->animation->nextFrame_0();
    }
    public function reset_0() {
        $this->animation->reset_0();
    }
    public function setFrame_1($index) {
        $this->animation->setFrame_1($index);
    }
    public function getFrame_0() {
        return $this->animation->getFrame_0();
    }
    public function getAnimationSize_0() {
        return $this->animation->getAnimationSize_0();
    }
    public function getSize_0() {
        return $this->animation->getSize_0();
    }
    public function previousFrame_0() {
        $this->animation->previousFrame_0();
    }
    public function isLastFrame_0() {
        return $this->animation->isLastFrame_0();
    }
    public function setSequence_1($sequence) {
        $this->animation->setSequence_1($sequence);
    }
    public function getSequence_0() {
        return $this->animation->getSequence_0();
    }
    public function getWidth_0() {
        return $this->animation->getWidth_0();
    }
    public function paintXY_3($graphics, $x, $y) {
        try {
            $this->animation->paintXY_3($graphics, $x, $y);
        } catch (\Throwable $jxN80335) {
            $jcN80335 = \JR::caught($jxN80335);
            if (($jcN80335 instanceof \java\lang\Exception)) {
                $e = $jcN80335;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
            } else {
                throw $jxN80335;
            }
        }
    }
    public function paintThreedXYZ_4($graphics, $x, $y, $z) {
        try {
            $this->animation->paintThreedXYZ_4($graphics, $x, $y, $z);
        } catch (\Throwable $jxN80606) {
            $jcN80606 = \JR::caught($jxN80606);
            if (($jcN80606 instanceof \java\lang\Exception)) {
                $e = $jcN80606;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
            } else {
                throw $jxN80606;
            }
        }
    }
    public function toString_0() {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $image = $this->animationInterfaceFactoryInterface->getImage_0();
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(parent::toString_0())->append_1($commonSeps->SPACE)->append_1($image->getName_0())->append_1($commonSeps->SPACE)->appendint_1(\JR::d2i($image->getWidth_0()))->append_1($commonSeps->SPACE)->appendint_1($image->getHeight_0())->toString_0();
    }
}

class LazyImageRotationAnimation_ActualRotationAnimation extends \org\allbinary\animation\RotationAnimation {
    public $animationBehavior = null;
    public $jouter = null;
    public $lazyImageRotationAnimation = null;
    public $index = 0;
    public static $jci_LazyImageRotationAnimation_ActualRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_LazyImageRotationAnimation_ActualRotationAnimation) {
            return;
        }
        self::$jci_LazyImageRotationAnimation_ActualRotationAnimation = true;
    }

    public function initFields_LazyImageRotationAnimation_ActualRotationAnimation() {
        return $this;
    }
            public function jinit_LazyImageRotationAnimation_ActualRotationAnimation_1($lazyImageRotationAnimation) {
                $this->jinit_RotationAnimation_3(\org\allbinary\math\AngleInfo::getInstance_1(\org\allbinary\math\AngleFactory::getInstance_0()->QUARTER_TOTAL_ANGLE), \org\allbinary\util\CircularIndexUtil::createInstance_1(4), $this->animationBehavior);
                $this->initFields_LazyImageRotationAnimation_ActualRotationAnimation();
                $this->lazyImageRotationAnimation = $lazyImageRotationAnimation;
                return $this;
            }
            public function setFrame_1($index) {
                $this->index = $index;
            }
            public function getFrame_0() {
                return $this->index;
            }
            public function paintXY_3($graphics, $x, $y) {
                try {
                    \org\allbinary\image\ImageCacheFactory::getInstance_0()->insertFirst_1($this->jouter);
                    $this->lazyImageRotationAnimation->animation = $this->lazyImageRotationAnimation->NULL_INDEX_ANIMATION;
                } catch (\Throwable $jxN76352) {
                    $jcN76352 = \JR::caught($jxN76352);
                    if (($jcN76352 instanceof \java\lang\Exception)) {
                        $e = $jcN76352;
                    $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
                    $logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
                    } else {
                        throw $jxN76352;
                    }
                }
            }
            public function paintThreedXYZ_4($graphics, $x, $y, $z) {
                try {
                    \org\allbinary\image\ImageCacheFactory::getInstance_0()->insertFirst_1($this->jouter);
                    $this->lazyImageRotationAnimation->animation = $this->lazyImageRotationAnimation->NULL_INDEX_ANIMATION;
                } catch (\Throwable $jxN76706) {
                    $jcN76706 = \JR::caught($jxN76706);
                    if (($jcN76706 instanceof \java\lang\Exception)) {
                        $e = $jcN76706;
                    $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
                    $logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
                    } else {
                        throw $jxN76706;
                    }
                }
            }
}

\org\allbinary\animation\image\LazyImageRotationAnimation::jclinit();
\org\allbinary\animation\image\LazyImageRotationAnimation_ActualRotationAnimation::jclinit();

