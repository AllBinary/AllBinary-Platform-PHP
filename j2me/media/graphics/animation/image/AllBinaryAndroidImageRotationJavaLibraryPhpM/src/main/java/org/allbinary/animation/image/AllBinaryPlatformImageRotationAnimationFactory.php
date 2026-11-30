<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AllBinaryPlatformImageRotationAnimationFactory extends \org\allbinary\animation\image\AllBinaryAndroidImageRotationAnimationFactory {
    public static $jci_AllBinaryPlatformImageRotationAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryPlatformImageRotationAnimationFactory) {
            return;
        }
        self::$jci_AllBinaryPlatformImageRotationAnimationFactory = true;
    }

    public function initFields_AllBinaryPlatformImageRotationAnimationFactory() {
        return $this;
    }
    public function jinit_AllBinaryPlatformImageRotationAnimationFactory_6($image, $width, $height, $angleIncrement, $animationBehaviorFactory, $resizeCanvasForRotation) {
        $this->jinit_AllBinaryAndroidImageRotationAnimationFactory_6($image, $width, $height, $angleIncrement, $animationBehaviorFactory, $resizeCanvasForRotation);
        $this->initFields_AllBinaryPlatformImageRotationAnimationFactory();
        return $this;
    }
}

\org\allbinary\animation\image\AllBinaryPlatformImageRotationAnimationFactory::jclinit();

