<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ImageAnimationFactory extends \org\allbinary\animation\image\BaseImageAnimationFactory {
    public static $jci_ImageAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_ImageAnimationFactory) {
            return;
        }
        self::$jci_ImageAnimationFactory = true;
    }

    public function initFields_ImageAnimationFactory() {
        return $this;
    }
    public static function createFactory_1($image) {
        return (new \org\allbinary\animation\image\ImageAnimationFactory())->jinit_ImageAnimationFactory_6($image, $image->getWidth_0(), $image->getHeight_0(), 0, 0, \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0());
    }
    public function jinit_ImageAnimationFactory_6($image, $width, $height, $dx, $dy, $animationBehaviorFactory) {
        $this->jinit_BaseImageAnimationFactory_7($image, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $width, $height, $dx, $dy, $animationBehaviorFactory);
        $this->initFields_ImageAnimationFactory();
        return $this;
    }
    public function getInstance_1($instanceId) {
        $scaledImage = $this->animationFactoryImageScaleUtil->createImage_5($this->getImage_0(), $this->animationFactoryInitializationVisitor->width, $this->animationFactoryInitializationVisitor->height, $this->scaleProperties->scaleWidth, $this->scaleProperties->scaleHeight);
        $openGLUtil = \org\allbinary\graphics\opengles\OpenGLUtil::getInstance_0();
        $scaledImage = $openGLUtil->addImage_1($scaledImage);
        if ((($this->animationFactoryInitializationVisitor->dx != 0) || ($this->animationFactoryInitializationVisitor->dy != 0))) {
            $this->animationFactoryImageScaleUtil->processAdjust_1($this);
            return (new \org\allbinary\animation\image\AdjustedImageAnimation())->jinit_AdjustedImageAnimation_4($scaledImage, $this->animationFactoryInitializationVisitor->dx, $this->animationFactoryInitializationVisitor->dy, $this->animationBehaviorFactory->getOrCreateInstance_0());
        } else {
            return (new \org\allbinary\animation\image\ImageAnimation())->jinit_ImageAnimation_2($scaledImage, $this->animationBehaviorFactory->getOrCreateInstance_0());
        }
    }
}

\org\allbinary\animation\image\ImageAnimationFactory::jclinit();

