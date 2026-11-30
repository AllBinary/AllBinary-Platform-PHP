<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class BottomToTopImageAnimationFactory extends \org\allbinary\animation\image\BaseImageAnimationFactory {
    public static $jci_BottomToTopImageAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_BottomToTopImageAnimationFactory) {
            return;
        }
        self::$jci_BottomToTopImageAnimationFactory = true;
    }

    public function initFields_BottomToTopImageAnimationFactory() {
        return $this;
    }
    public function jinit_BottomToTopImageAnimationFactory_2($image, $animationBehaviorFactory) {
        $this->jinit_BaseImageAnimationFactory_7($image, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $image->getWidth_0(), $image->getHeight_0(), 0, 0, $animationBehaviorFactory);
        $this->initFields_BottomToTopImageAnimationFactory();
        return $this;
    }
    public function getInstance_1($instanceId) {
        $scaledImage = $this->animationFactoryImageScaleUtil->createImage_5($this->getImage_0(), $this->animationFactoryInitializationVisitor->width, $this->animationFactoryInitializationVisitor->height, $this->scaleProperties->scaleWidth, $this->scaleProperties->scaleHeight);
        return (new \org\allbinary\animation\image\BottomToTopImageAnimation())->jinit_BottomToTopImageAnimation_2($scaledImage, $this->animationBehaviorFactory->getOrCreateInstance_0());
    }
}

\org\allbinary\animation\image\BottomToTopImageAnimationFactory::jclinit();

