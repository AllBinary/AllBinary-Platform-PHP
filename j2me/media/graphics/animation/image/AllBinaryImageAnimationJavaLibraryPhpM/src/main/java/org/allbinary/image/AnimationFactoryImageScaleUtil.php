<?php
// Generated Code Do Not Modify
namespace org\allbinary\image;

class AnimationFactoryImageScaleUtil extends \java\lang\Object_ {
    public $imageScaleUtil = null;
    public static $jci_AnimationFactoryImageScaleUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AnimationFactoryImageScaleUtil) {
            return;
        }
        self::$jci_AnimationFactoryImageScaleUtil = true;
        self::$instance = (new \org\allbinary\image\AnimationFactoryImageScaleUtil())->jinit_AnimationFactoryImageScaleUtil_0();
    }

    public function initFields_AnimationFactoryImageScaleUtil() {
        $this->imageScaleUtil = \org\allbinary\media\image\ImageJ2MEScaleUtil::getInstance_0();
        return $this;
    }

    public function jinit_AnimationFactoryImageScaleUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AnimationFactoryImageScaleUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function createImage_5($image, $width, $height, $scaleWidth, $scaleHeight) {
        $scaledImage = null;
        if ((($scaleWidth != 0) && ($scaleHeight != 0))) {
            $scaleX = \JR::f32(\JR::ddiv((\JR::f32($scaleWidth)), (\JR::f32($width))));
            $scaleY = \JR::f32(\JR::ddiv((\JR::f32($scaleHeight)), (\JR::f32($height))));
            if ((((($scaleX == \JR::f32(1.0)) && ($scaleY == \JR::f32(1.0)))) || ((($scaleX == \JR::f32(0.0)) || ($scaleY == \JR::f32(0.0)))))) {
                $scaledImage = $image;
            } else {
                $scaledWidth = \JR::d2i((\JR::f32($scaleX * \JR::f32($width))));
                $scaledHeight = \JR::d2i((\JR::f32($scaleY * \JR::f32($height))));
                $scaledImage = $this->imageScaleUtil->scale_3($image, $scaledWidth, $scaledHeight);
            }
        } else {
            $scaledImage = $image;
        }
        return $scaledImage;
    }
    public function processAdjust_1($baseImageAnimationFactory) {
        $scaleProperties = $baseImageAnimationFactory->getScalePropertiesP_0();
        if ((($scaleProperties->scaleWidth != 0) && ($scaleProperties->scaleHeight != 0))) {
            $animationFactoryInitializationVisitor = $baseImageAnimationFactory->getAnimationFactoryInitializationVisitorP_0();
            $scaleX = \JR::f32(\JR::ddiv((\JR::f32($scaleProperties->scaleWidth)), (\JR::f32($animationFactoryInitializationVisitor->width))));
            $scaleY = \JR::f32(\JR::ddiv((\JR::f32($scaleProperties->scaleHeight)), (\JR::f32($animationFactoryInitializationVisitor->height))));
            if ((((($scaleX == \JR::f32(1.0)) && ($scaleY == \JR::f32(1.0)))) || ((($scaleX == \JR::f32(0.0)) || ($scaleY == \JR::f32(0.0)))))) {
            } else {
                $animationFactoryInitializationVisitor->dx = \JR::d2i((\JR::f32(\JR::f32($animationFactoryInitializationVisitor->originalDx) * $scaleX)));
                $animationFactoryInitializationVisitor->dy = \JR::d2i((\JR::f32(\JR::f32($animationFactoryInitializationVisitor->originalDy) * $scaleY)));
            }
        } else {
        }
    }
}

\org\allbinary\image\AnimationFactoryImageScaleUtil::jclinit();

