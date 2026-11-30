<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class VectorToImageArrayRotationAnimationFactory extends \org\allbinary\animation\image\BaseImageAnimationFactory {
    public $imageArray = null;
    public $angleIncrement = 0;
    public static $jci_VectorToImageArrayRotationAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_VectorToImageArrayRotationAnimationFactory) {
            return;
        }
        self::$jci_VectorToImageArrayRotationAnimationFactory = true;
    }

    public function initFields_VectorToImageArrayRotationAnimationFactory() {
        $this->imageArray = \javax\microedition\lcdui\NullImage::$NULL_IMAGE_ARRAY;
        return $this;
    }
    public function jinit_VectorToImageArrayRotationAnimationFactory_3($vectorInfo, $basicColor, $animationBehaviorFactory) {
        $this->jinit_BaseImageAnimationFactory_7(\org\allbinary\image\AnimationFrameToImageUtil::getInstance_0()->getInstanceTranslate_3($vectorInfo->getWidth_0(), $vectorInfo->getHeight_0(), \org\allbinary\animation\VectorAnimation::createVectorAnimation_3($vectorInfo->getPoints_0(), $basicColor, $animationBehaviorFactory->getOrCreateInstance_0())), \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), 0, 0, 0, 0, $animationBehaviorFactory);
        $this->initFields_VectorToImageArrayRotationAnimationFactory();
        $this->init_0();
        return $this;
    }
    public function init_0() {
        $angleFactory = \org\allbinary\math\AngleFactory::getInstance_0();
        $this->angleIncrement = \JR::idiv($angleFactory->TOTAL_ANGLE, \org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0()->getGameControlFidelity_0());
        $this->imageArray = \org\allbinary\media\image\ImageToRotationImageArrayUtil::getInstance_0()->generate_3($this->getImage_0(), $this->getAngleIncrement_0(), $angleFactory->TOTAL_ANGLE);
    }
    public function getInstance_1($instanceId) {
        if ((($this->animationFactoryInitializationVisitor->dx != 0) || ($this->animationFactoryInitializationVisitor->dy != 0))) {
            return (new \org\allbinary\animation\image\AdjustedImageArrayRotationAnimation())->jinit_AdjustedImageArrayRotationAnimation_6($this->imageArray, \org\allbinary\math\AngleInfo::getInstance_1(\JR::i16($this->getAngleIncrement_0())), \org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE, $this->animationFactoryInitializationVisitor->dx, $this->animationFactoryInitializationVisitor->dy, $this->animationBehaviorFactory->getOrCreateInstance_0());
        } else {
            return \org\allbinary\animation\image\AdjustedImageArrayRotationAnimation::createAnimation_4($this->imageArray, \org\allbinary\math\AngleInfo::getInstance_1(\JR::i16($this->angleIncrement)), \org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE, $this->animationBehaviorFactory->getOrCreateInstance_0());
        }
    }
    public function getAngleIncrement_0() {
        return $this->angleIncrement;
    }
    public function setInitialScale_1($scaleProperties) {
    }
}

\org\allbinary\animation\image\VectorToImageArrayRotationAnimationFactory::jclinit();

