<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class RightToLeftImageAnimationFactory extends \org\allbinary\animation\image\BaseImageAnimationFactory {
    public static $jci_RightToLeftImageAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_RightToLeftImageAnimationFactory) {
            return;
        }
        self::$jci_RightToLeftImageAnimationFactory = true;
    }

    public function initFields_RightToLeftImageAnimationFactory() {
        return $this;
    }
    public function jinit_RightToLeftImageAnimationFactory_4($image, $dx, $dy, $animationBehaviorFactory) {
        $this->jinit_BaseImageAnimationFactory_7($image, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $image->getWidth_0(), $image->getHeight_0(), $dx, $dy, $animationBehaviorFactory);
        $this->initFields_RightToLeftImageAnimationFactory();
        return $this;
    }
    public function getInstance_1($instanceId) {
        $scaledImage = $this->animationFactoryImageScaleUtil->createImage_5($this->getImage_0(), $this->animationFactoryInitializationVisitor->width, $this->animationFactoryInitializationVisitor->height, $this->scaleProperties->scaleWidth, $this->scaleProperties->scaleHeight);
        if ((($this->animationFactoryInitializationVisitor->dx != 0) || ($this->animationFactoryInitializationVisitor->dy != 0))) {
            $this->animationFactoryImageScaleUtil->processAdjust_1($this);
            return (new \org\allbinary\animation\image\AdjustedRightToLeftImageAnimation())->jinit_AdjustedRightToLeftImageAnimation_4($scaledImage, $this->animationFactoryInitializationVisitor->dx, $this->animationFactoryInitializationVisitor->dy, $this->animationBehaviorFactory->getOrCreateInstance_0());
        } else {
            return (new \org\allbinary\animation\image\RightToLeftImageAnimation())->jinit_RightToLeftImageAnimation_2($scaledImage, $this->animationBehaviorFactory->getOrCreateInstance_0());
        }
    }
}

\org\allbinary\animation\image\RightToLeftImageAnimationFactory::jclinit();

