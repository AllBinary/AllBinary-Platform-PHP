<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AllBinaryJ2SEImageRotationAnimationFactory extends \org\allbinary\animation\image\BaseImageAnimationFactory {
    public $angleIncrementP = 0;
    public $resizeCanvasForRotation = false;
    public static $jci_AllBinaryJ2SEImageRotationAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryJ2SEImageRotationAnimationFactory) {
            return;
        }
        self::$jci_AllBinaryJ2SEImageRotationAnimationFactory = true;
    }

    public function initFields_AllBinaryJ2SEImageRotationAnimationFactory() {
        return $this;
    }
    public static function createDXY_8($image, $width, $height, $dx, $dy, $angleIncrement, $animationBehaviorFactory, $resizeCanvasForRotation) {
        $imageRotationAnimationFactory = (new \org\allbinary\animation\image\AllBinaryJ2SEImageRotationAnimationFactory())->jinit_AllBinaryJ2SEImageRotationAnimationFactory_6($image, $width, $height, $angleIncrement, $animationBehaviorFactory, $resizeCanvasForRotation);
        $imageRotationAnimationFactory->animationFactoryInitializationVisitor->dx = $dx;
        $imageRotationAnimationFactory->animationFactoryInitializationVisitor->dy = $dy;
        $imageRotationAnimationFactory->animationFactoryInitializationVisitor->originalDx = $dx;
        $imageRotationAnimationFactory->animationFactoryInitializationVisitor->originalDy = $dy;
        return $imageRotationAnimationFactory;
    }
    public function jinit_AllBinaryJ2SEImageRotationAnimationFactory_6($image, $width, $height, $angleIncrement, $animationBehaviorFactory, $resizeCanvasForRotation) {
        $this->jinit_BaseImageAnimationFactory_7($image, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $width, $height, 0, 0, $animationBehaviorFactory);
        $this->initFields_AllBinaryJ2SEImageRotationAnimationFactory();
        $this->angleIncrementP = $angleIncrement;
        $this->resizeCanvasForRotation = $resizeCanvasForRotation;
        return $this;
    }
    public function getCanvasImage_0() {
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        if (($this->resizeCanvasForRotation && (!$features->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL)))) {
            return \org\allbinary\media\image\ImageCopyUtil::getInstance_0()->createImageScale_3($this->getImage_0(), \JR::f32(1.44), false);
        } else {
            return $this->getImage_0();
        }
    }
    public function getInstance_1($instanceId) {
        $imageCopyUtil = \org\allbinary\media\image\ImageCopyUtil::getInstance_0();
        $canvasImage = $this->getCanvasImage_0();
        $scaledImage = $this->animationFactoryImageScaleUtil->createImage_5($canvasImage, $this->animationFactoryInitializationVisitor->width, $this->animationFactoryInitializationVisitor->height, $this->scaleProperties->scaleWidth, $this->scaleProperties->scaleHeight);
        $openGLUtil = \org\allbinary\graphics\opengles\OpenGLUtil::getInstance_0();
        $scaledImage = $openGLUtil->addImage_1($scaledImage);
        $copyOfScaledImage = $imageCopyUtil->createImageForRotation_1($scaledImage);
        if ((($this->animationFactoryInitializationVisitor->dx != 0) || ($this->animationFactoryInitializationVisitor->dy != 0))) {
            $this->animationFactoryImageScaleUtil->processAdjust_1($this);
            return (new \org\allbinary\animation\image\AllBinaryAdjustedJ2SEImageRotationAnimation())->jinit_AllBinaryAdjustedJ2SEImageRotationAnimation_7($scaledImage, $copyOfScaledImage, \org\allbinary\math\AngleInfo::getInstance_1($this->angleIncrementP), \org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE, $this->animationFactoryInitializationVisitor->dx, $this->animationFactoryInitializationVisitor->dy, $this->animationBehaviorFactory->getOrCreateInstance_0());
        } else {
            return (new \org\allbinary\animation\image\AllBinaryJ2SEImageRotationAnimation())->jinit_AllBinaryJ2SEImageRotationAnimation_5($scaledImage, $copyOfScaledImage, \org\allbinary\math\AngleInfo::getInstance_1($this->angleIncrementP), \org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE, $this->animationBehaviorFactory->getOrCreateInstance_0());
        }
    }
    public function getAngleIncrement_0() {
        return $this->angleIncrementP;
    }
}

\org\allbinary\animation\image\AllBinaryJ2SEImageRotationAnimationFactory::jclinit();

