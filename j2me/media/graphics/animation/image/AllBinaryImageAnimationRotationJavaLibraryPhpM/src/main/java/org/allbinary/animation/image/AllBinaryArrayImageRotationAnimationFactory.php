<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AllBinaryArrayImageRotationAnimationFactory extends \org\allbinary\animation\image\BaseImageAnimationFactory {
    public $imageArray = null;
    public $angleIncrement = 0;
    public static $jci_AllBinaryArrayImageRotationAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryArrayImageRotationAnimationFactory) {
            return;
        }
        self::$jci_AllBinaryArrayImageRotationAnimationFactory = true;
    }

    public function initFields_AllBinaryArrayImageRotationAnimationFactory() {
        $this->imageArray = \javax\microedition\lcdui\NullImage::$NULL_IMAGE_ARRAY;
        return $this;
    }
    public static function createFactory_3($image, $dx, $dy) {
        $arrayImageRotationAnimationFactory = (new \org\allbinary\animation\image\AllBinaryArrayImageRotationAnimationFactory())->jinit_AllBinaryArrayImageRotationAnimationFactory_5($image, $image->getWidth_0(), $image->getHeight_0(), \JR::idiv(\org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE, \org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0()->getGameControlFidelity_0()), \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0());
        $arrayImageRotationAnimationFactory->initDXY_2($dx, $dy);
        return $arrayImageRotationAnimationFactory;
    }
    public static function createFactoryA_4($image, $dx, $dy, $angleIncrement) {
        $arrayImageRotationAnimationFactory = (new \org\allbinary\animation\image\AllBinaryArrayImageRotationAnimationFactory())->jinit_AllBinaryArrayImageRotationAnimationFactory_5($image, $image->getWidth_0(), $image->getHeight_0(), $angleIncrement, \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0());
        $arrayImageRotationAnimationFactory->initDXY_2($dx, $dy);
        return $arrayImageRotationAnimationFactory;
    }
    public function jinit_AllBinaryArrayImageRotationAnimationFactory_5($image, $width, $height, $angleIncrement, $animationBehaviorFactory) {
        $this->jinit_BaseImageAnimationFactory_7($image, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $width, $height, 0, 0, $animationBehaviorFactory);
        $this->initFields_AllBinaryArrayImageRotationAnimationFactory();
        $this->angleIncrement = $angleIncrement;
        $this->init_0();
        return $this;
    }
    public function init_0() {
        $this->setImageArray_1(\org\allbinary\media\image\ImageToRotationImageArrayUtil::getInstance_0()->generate_3($this->getImage_0(), $this->getAngleIncrement_0(), \org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE));
    }
    public function initDXY_2($dx, $dy) {
        $this->animationFactoryInitializationVisitor->dx = $dx;
        $this->animationFactoryInitializationVisitor->dy = $dy;
        $this->animationFactoryInitializationVisitor->originalDx = $dx;
        $this->animationFactoryInitializationVisitor->originalDy = $dy;
    }
    public function getInstance_1($instanceId) {
        $scaledImageArray = \JR::newArray(\count($this->imageArray), null);
        $size = \count($scaledImageArray);
        $image = $this->getImage_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $scaledImageArray[$index] = $this->animationFactoryImageScaleUtil->createImage_5($image, $image->getWidth_0(), $image->getHeight_0(), $this->scaleProperties->scaleWidth, $this->scaleProperties->scaleHeight);
        }
        if ((($this->animationFactoryInitializationVisitor->dx != 0) || ($this->animationFactoryInitializationVisitor->dy != 0))) {
            $this->animationFactoryImageScaleUtil->processAdjust_1($this);
            return (new \org\allbinary\animation\image\AdjustedImageArrayRotationAnimation())->jinit_AdjustedImageArrayRotationAnimation_6($scaledImageArray, \org\allbinary\math\AngleInfo::getInstance_1(\JR::i16($this->getAngleIncrement_0())), \org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE, $this->animationFactoryInitializationVisitor->dx, $this->animationFactoryInitializationVisitor->dy, $this->animationBehaviorFactory->getOrCreateInstance_0());
        } else {
            return (new \org\allbinary\animation\image\ImageArrayRotationAnimation())->jinit_ImageArrayRotationAnimation_4($scaledImageArray, \org\allbinary\math\AngleInfo::getInstance_1(\JR::i16($this->getAngleIncrement_0())), \org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE, $this->animationBehaviorFactory->getOrCreateInstance_0());
        }
    }
    public function setImageArray_1($imageArray) {
        $this->imageArray = $imageArray;
    }
    public function getAngleIncrement_0() {
        return $this->angleIncrement;
    }
}

\org\allbinary\animation\image\AllBinaryArrayImageRotationAnimationFactory::jclinit();

