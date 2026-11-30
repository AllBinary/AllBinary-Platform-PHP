<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AllBinaryHTMLImageRotationAnimationFactory extends \org\allbinary\animation\image\BaseImageAnimationFactory {
    public $angleIncrement = 0;
    public static $jci_AllBinaryHTMLImageRotationAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryHTMLImageRotationAnimationFactory) {
            return;
        }
        self::$jci_AllBinaryHTMLImageRotationAnimationFactory = true;
    }

    public function initFields_AllBinaryHTMLImageRotationAnimationFactory() {
        return $this;
    }
    public static function createFactoryADXY_7($image, $width, $height, $dx, $dy, $angleIncrement, $animationBehaviorFactory) {
        $htmlImageRotationAnimationFactory = (new \org\allbinary\animation\image\AllBinaryHTMLImageRotationAnimationFactory())->jinit_AllBinaryHTMLImageRotationAnimationFactory_5($image, $width, $height, $angleIncrement, $animationBehaviorFactory);
        $htmlImageRotationAnimationFactory->init_2($dx, $dy);
        return $htmlImageRotationAnimationFactory;
    }
    public function jinit_AllBinaryHTMLImageRotationAnimationFactory_5($image, $width, $height, $angleIncrement, $animationBehaviorFactory) {
        $this->jinit_BaseImageAnimationFactory_7($image, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $width, $height, 0, 0, $animationBehaviorFactory);
        $this->initFields_AllBinaryHTMLImageRotationAnimationFactory();
        $this->angleIncrement = $angleIncrement;
        return $this;
    }
    public function init_2($dx, $dy) {
        $this->animationFactoryInitializationVisitor->dx = $dx;
        $this->animationFactoryInitializationVisitor->dy = $dy;
        $this->animationFactoryInitializationVisitor->originalDx = $dx;
        $this->animationFactoryInitializationVisitor->originalDy = $dy;
    }
    public function getInstance_1($instanceId) {
        $scaledImage = $this->animationFactoryImageScaleUtil->createImage_5($this->getImage_0(), $this->animationFactoryInitializationVisitor->width, $this->animationFactoryInitializationVisitor->height, $this->scaleProperties->scaleWidth, $this->scaleProperties->scaleHeight);
        $copyOfScaledImage = \org\allbinary\media\image\ImageCopyUtil::getInstance_0()->createImage_1($scaledImage);
        if ((($this->animationFactoryInitializationVisitor->dx != 0) || ($this->animationFactoryInitializationVisitor->dy != 0))) {
            $this->animationFactoryImageScaleUtil->processAdjust_1($this);
            return (new \org\allbinary\animation\image\AllBinaryAdjustedHTMLImageRotationAnimation())->jinit_AllBinaryAdjustedHTMLImageRotationAnimation_7($scaledImage, $copyOfScaledImage, \org\allbinary\math\AngleInfo::getInstance_1($this->getAngleIncrement_0()), \org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE, $this->animationFactoryInitializationVisitor->dx, $this->animationFactoryInitializationVisitor->dy, $this->animationBehaviorFactory->getOrCreateInstance_0());
        } else {
            return (new \org\allbinary\animation\image\AllBinaryHTMLImageRotationAnimation())->jinit_AllBinaryHTMLImageRotationAnimation_5($scaledImage, $copyOfScaledImage, \org\allbinary\math\AngleInfo::getInstance_1($this->angleIncrement), \org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE, $this->animationBehaviorFactory->getOrCreateInstance_0());
        }
    }
    public function getAngleIncrement_0() {
        return $this->angleIncrement;
    }
}

\org\allbinary\animation\image\AllBinaryHTMLImageRotationAnimationFactory::jclinit();

