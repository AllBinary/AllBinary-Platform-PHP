<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ImageArrayRotationAnimationCacheable extends \org\allbinary\animation\image\AdjustedImageArrayRotationAnimation implements \org\allbinary\logic\util\cache\CacheableInterface {
    public static $jci_ImageArrayRotationAnimationCacheable = false;

    public static function jclinit() {
        if (self::$jci_ImageArrayRotationAnimationCacheable) {
            return;
        }
        self::$jci_ImageArrayRotationAnimationCacheable = true;
    }

    public function initFields_ImageArrayRotationAnimationCacheable() {
        return $this;
    }
    public function jinit_ImageArrayRotationAnimationCacheable_2($anyType, $animationBehavior) {
        $this->jinit_AdjustedImageArrayRotationAnimation_6(($anyType)->getImageArray_0(), ($anyType)->getAngleInfoP_0(), ($anyType)->getTotalAngle_0(), ($anyType)->getDx_0(), ($anyType)->getDy_0(), $animationBehavior);
        $this->initFields_ImageArrayRotationAnimationCacheable();
        return $this;
    }
    public function getKey_0() {
        return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }
    public function toString_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
}

\org\allbinary\animation\image\ImageArrayRotationAnimationCacheable::jclinit();

