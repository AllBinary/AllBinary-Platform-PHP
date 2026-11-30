<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class TopToBottomImageAnimationFactory extends \org\allbinary\animation\image\BaseImageAnimationFactory {
    public static $jci_TopToBottomImageAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_TopToBottomImageAnimationFactory) {
            return;
        }
        self::$jci_TopToBottomImageAnimationFactory = true;
    }

    public function initFields_TopToBottomImageAnimationFactory() {
        return $this;
    }
    public function jinit_TopToBottomImageAnimationFactory_3($image, $sequenceArray, $animationBehaviorFactory) {
        $this->jinit_BaseImageAnimationFactory_7($image, $sequenceArray, $image->getWidth_0(), $image->getHeight_0(), 0, 0, $animationBehaviorFactory);
        $this->initFields_TopToBottomImageAnimationFactory();
        return $this;
    }
    public function getInstance_1($instanceId) {
        $scaledImage = $this->animationFactoryImageScaleUtil->createImage_5($this->getImage_0(), $this->animationFactoryInitializationVisitor->width, $this->animationFactoryInitializationVisitor->height, $this->scaleProperties->scaleWidth, $this->scaleProperties->scaleHeight);
        return (new \org\allbinary\animation\image\TopToBottomImageAnimation())->jinit_TopToBottomImageAnimation_3($scaledImage, $this->getSequenceArray_0(), $this->animationBehaviorFactory->getOrCreateInstance_0());
    }
}

\org\allbinary\animation\image\TopToBottomImageAnimationFactory::jclinit();

