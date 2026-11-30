<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class PooledImageArrayRotationAnimationFactory extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface {
    public $allBinaryImageRotationAnimationInfo = null;
    public $animationBehaviorFactory = null;
    public static $jci_PooledImageArrayRotationAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_PooledImageArrayRotationAnimationFactory) {
            return;
        }
        self::$jci_PooledImageArrayRotationAnimationFactory = true;
    }

    public function initFields_PooledImageArrayRotationAnimationFactory() {
        $this->allBinaryImageRotationAnimationInfo = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
        return $this;
    }
    public static function createFactory_2($image, $animationBehaviorFactory) {
        $totalAngle = \org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE;
        $angleIncrement = (\JR::idiv($totalAngle, \org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0()->getGameControlFidelity_0()));
        return (new \org\allbinary\animation\image\PooledImageArrayRotationAnimationFactory())->jinit_PooledImageArrayRotationAnimationFactory_7($image, $image->getWidth_0(), $image->getHeight_0(), \JR::i32(-(\JR::shr($image->getWidth_0(), 2))), \JR::i32(-(\JR::shr($image->getHeight_0(), 2))), $angleIncrement, $animationBehaviorFactory);
    }
    public static function createDXY_4($image, $dx, $dy, $animationBehaviorFactory) {
        $totalAngle = \org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE;
        $angleIncrement = (\JR::idiv($totalAngle, \org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0()->getGameControlFidelity_0()));
        return (new \org\allbinary\animation\image\PooledImageArrayRotationAnimationFactory())->jinit_PooledImageArrayRotationAnimationFactory_7($image, $image->getWidth_0(), $image->getHeight_0(), $dx, $dy, $angleIncrement, $animationBehaviorFactory);
    }
    public function jinit_PooledImageArrayRotationAnimationFactory_7($image, $width, $height, $dx, $dy, $angleIncrement, $animationBehaviorFactory) {
        $this->jinit_Object_0();
        $this->initFields_PooledImageArrayRotationAnimationFactory();
        $this->animationBehaviorFactory = $animationBehaviorFactory;
        $totalAngle = \org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE;
        $imageArray = \org\allbinary\media\image\ImageToRotationImageArrayUtil::getInstance_0()->generate_3($image, $angleIncrement, $totalAngle);
        $this->allBinaryImageRotationAnimationInfo = (new \org\allbinary\animation\image\ImageArrayRotationAnimationInfo())->jinit_ImageArrayRotationAnimationInfo_5($imageArray, $angleIncrement, $totalAngle, $dx, $dy);
        return $this;
    }
    public function getInstance_1($instanceId) {
        return \org\allbinary\animation\image\AdjustedImageArrayRotationAnimation::createAdjustedImageArrayRotationAnimationInfo_2($this->allBinaryImageRotationAnimationInfo, $this->animationBehaviorFactory->getOrCreateInstance_0());
    }
    public function setInitialScale_1($scaleProperties) {
    }
}

\org\allbinary\animation\image\PooledImageArrayRotationAnimationFactory::jclinit();

