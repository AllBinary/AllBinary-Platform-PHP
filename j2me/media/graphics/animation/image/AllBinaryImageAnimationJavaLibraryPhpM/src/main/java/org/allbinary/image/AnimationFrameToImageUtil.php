<?php
// Generated Code Do Not Modify
namespace org\allbinary\image;

class AnimationFrameToImageUtil extends \java\lang\Object_ {
    public static $jci_AnimationFrameToImageUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AnimationFrameToImageUtil) {
            return;
        }
        self::$jci_AnimationFrameToImageUtil = true;
        self::$instance = (new \org\allbinary\image\AnimationFrameToImageUtil())->jinit_AnimationFrameToImageUtil_0();
    }

    public function initFields_AnimationFrameToImageUtil() {
        return $this;
    }

    public function jinit_AnimationFrameToImageUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AnimationFrameToImageUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getInstanceTranslate_3($width, $height, $animationInterface) {
        $image = \org\allbinary\image\GameFeatureImageCacheFactory::getInstance_0()->get_3(\JR::getClass(self::$instance)->getName_0(), (\JR::shr((\JR::i32($width * 3)), 1)), (\JR::shr((\JR::i32($height * 3)), 1)));
        $graphics = $image->getGraphics_0();
        $tranlateX = (\JR::shr($width, 2));
        $tranlateY = (\JR::shr($height, 2));
        $graphics->translate_2($tranlateX, $tranlateY);
        $animationInterface->paintXY_3($graphics, 0, 0);
        $graphics->translate_2(\JR::i32(-$tranlateX), \JR::i32(-$tranlateY));
        return $image;
    }
    public function getInstanceWH_3($width, $height, $animationInterface) {
        $image = \org\allbinary\image\GameFeatureImageCacheFactory::getInstance_0()->get_3(\JR::getClass(self::$instance)->getName_0(), $width, $height);
        $graphics = $image->getGraphics_0();
        $animationInterface->paintXY_3($graphics, 0, 0);
        return $image;
    }
}

\org\allbinary\image\AnimationFrameToImageUtil::jclinit();

