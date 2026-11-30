<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\sprite;

class AnimationFactorySpriteScaleUtil extends \java\lang\Object_ {
    public $imageCache = null;
    public $imageScaleUtil = null;
    public $openGLUtil = null;
    public $j2seMath = null;
    public $openGLESImageExclusionUtil = null;
    public static $jci_AnimationFactorySpriteScaleUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AnimationFactorySpriteScaleUtil) {
            return;
        }
        self::$jci_AnimationFactorySpriteScaleUtil = true;
        self::$instance = (new \org\allbinary\image\sprite\AnimationFactorySpriteScaleUtil())->jinit_AnimationFactorySpriteScaleUtil_0();
    }

    public function initFields_AnimationFactorySpriteScaleUtil() {
        $this->imageCache = \org\allbinary\image\ImageCacheFactory::getInstance_0();
        $this->imageScaleUtil = \org\allbinary\media\image\ImageScaleUtil::getInstance_0();
        $this->openGLUtil = \org\allbinary\graphics\opengles\OpenGLUtil::getInstance_0();
        $this->j2seMath = \org\allbinary\logic\math\J2SEMath::getInstance_0();
        $this->openGLESImageExclusionUtil = \org\allbinary\image\opengles\OpenGLESImageExclusionUtil::getInstance_0();
        return $this;
    }

    public function jinit_AnimationFactorySpriteScaleUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AnimationFactorySpriteScaleUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function createImage_5($image, $width, $height, $scaleWidth, $scaleHeight) {
        $spriteFactory = \org\allbinary\game\layer\SpriteFactory::getInstance_0();
        $sprite = null;
        $scaledImage = null;
        if ((($scaleWidth != 0) && ($scaleHeight != 0))) {
            $scaleX = \JR::f32(\JR::ddiv((\JR::f32($scaleWidth)), (\JR::f32($width))));
            $scaleY = \JR::f32(\JR::ddiv((\JR::f32($scaleHeight)), (\JR::f32($height))));
            if ((((($scaleX == \JR::f32(1.0)) && ($scaleY == \JR::f32(1.0)))) || ((($scaleX == \JR::f32(0.0)) || ($scaleY == \JR::f32(0.0)))))) {
                $scaledImage = $this->openGLUtil->addImage_1($image);
                $sprite = $spriteFactory->createSprite_3($scaledImage, $width, $height);
            } else {
                if ($this->openGLESImageExclusionUtil->isCustomScaling_1($image)) {
                    $width2 = $this->j2seMath->round_1(\JR::f32(\JR::f32(($scaleWidth)) - \JR::f32(0.5)));
                    $height2 = $this->j2seMath->round_1(\JR::f32(\JR::f32(($scaleHeight)) - \JR::f32(0.5)));
                    $multiplesOf16Width = \JR::idiv($width2, 16);
                    $by16Width = \JR::i32($multiplesOf16Width * 16);
                    $scaleX = \JR::f32(\JR::ddiv((\JR::f32($by16Width)), \JR::f32($width)));
                    $multiplesOf16Height = \JR::idiv($height2, 16);
                    $by16Height = \JR::i32($multiplesOf16Height * 16);
                    $scaleY = \JR::f32(\JR::ddiv((\JR::f32($by16Height)), \JR::f32($height)));
                    if (($scaleWidth < $width)) {
                        $scaleX = \JR::f32($scaleX * \JR::f32(2.35));
                    }
                    if (($scaleHeight < $height)) {
                        $scaleY = \JR::f32($scaleY * \JR::f32(2.35));
                    }
                }
                $scaledImage = $this->imageScaleUtil->createImage2_7($this->imageCache, $image, $scaleX, \JR::f32(1.0), $scaleY, \JR::f32(1.0), true);
                $sprite = $spriteFactory->createSprite_3($scaledImage, \JR::d2i((\JR::f32(\JR::f32($width) * $scaleX))), \JR::d2i((\JR::f32(\JR::f32($height) * $scaleY))));
            }
        } else {
            $scaledImage = $this->openGLUtil->addImage_1($image);
            $sprite = $spriteFactory->createSprite_3($scaledImage, $width, $height);
        }
        return $sprite;
    }
}

\org\allbinary\image\sprite\AnimationFactorySpriteScaleUtil::jclinit();

