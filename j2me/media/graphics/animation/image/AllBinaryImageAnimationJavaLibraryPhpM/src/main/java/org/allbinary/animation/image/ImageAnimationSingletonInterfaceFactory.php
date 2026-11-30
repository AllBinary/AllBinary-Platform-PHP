<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ImageAnimationSingletonInterfaceFactory extends \org\allbinary\animation\SingletonAnimationInterfaceFactory {
    public static $jci_ImageAnimationSingletonInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_ImageAnimationSingletonInterfaceFactory) {
            return;
        }
        self::$jci_ImageAnimationSingletonInterfaceFactory = true;
    }

    public function initFields_ImageAnimationSingletonInterfaceFactory() {
        return $this;
    }
    public function jinit_ImageAnimationSingletonInterfaceFactory_3($animationInterface, $width, $height) {
        $this->jinit_SingletonAnimationInterfaceFactory_1((new \org\allbinary\animation\image\ImageAnimation())->jinit_ImageAnimation_2(\org\allbinary\image\AnimationFrameToImageUtil::getInstance_0()->getInstanceWH_3($width, $height, $animationInterface), \org\allbinary\animation\AnimationBehavior::getInstance_0()));
        $this->initFields_ImageAnimationSingletonInterfaceFactory();
        return $this;
    }
}

\org\allbinary\animation\image\ImageAnimationSingletonInterfaceFactory::jclinit();

