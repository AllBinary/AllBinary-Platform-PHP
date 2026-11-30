<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image\sprite;

class SpriteIndexedAnimationFactory extends \org\allbinary\animation\image\BaseImageAnimationFactory implements \org\allbinary\animation\ProceduralAnimationInterfaceFactoryInterface {
    public $animationFactorySpriteScaleUtil = null;
    public $basicColorArray = null;
    public static $jci_SpriteIndexedAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_SpriteIndexedAnimationFactory) {
            return;
        }
        self::$jci_SpriteIndexedAnimationFactory = true;
    }

    public function initFields_SpriteIndexedAnimationFactory() {
        $this->animationFactorySpriteScaleUtil = \org\allbinary\image\sprite\AnimationFactorySpriteScaleUtil::getInstance_0();
        $this->basicColorArray = \org\allbinary\graphics\color\BasicColorUtil::getInstance_0()->ZERO_ARRAY;
        return $this;
    }
    public static function createCWHDXY_7($image, $basicColorArray, $width, $height, $dx, $dy, $animationBehaviorFactory) {
        return (new \org\allbinary\animation\image\sprite\SpriteIndexedAnimationFactory())->jinit_SpriteIndexedAnimationFactory_8($image, $basicColorArray, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $width, $height, $dx, $dy, $animationBehaviorFactory);
    }
    public static function createCWH_5($image, $basicColorArray, $width, $height, $animationBehaviorFactory) {
        $spriteIndexedAnimationFactory = (new \org\allbinary\animation\image\sprite\SpriteIndexedAnimationFactory())->jinit_SpriteIndexedAnimationFactory_8($image, $basicColorArray, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $width, $height, 0, 0, $animationBehaviorFactory);
        $spriteIndexedAnimationFactory->initHWH_0();
        return $spriteIndexedAnimationFactory;
    }
    public static function createWH_4($image, $width, $height, $animationBehaviorFactory) {
        return (new \org\allbinary\animation\image\sprite\SpriteIndexedAnimationFactory())->jinit_SpriteIndexedAnimationFactory_8($image, \org\allbinary\graphics\color\BasicColorUtil::getInstance_0()->ZERO_ARRAY, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $width, $height, 0, 0, $animationBehaviorFactory);
    }
    public function jinit_SpriteIndexedAnimationFactory_8($image, $basicColorArray, $sequenceArray, $width, $height, $dx, $dy, $animationBehaviorFactory) {
        $this->jinit_BaseImageAnimationFactory_7($image, $sequenceArray, $width, $height, $dx, $dy, $animationBehaviorFactory);
        $this->initFields_SpriteIndexedAnimationFactory();
        $this->basicColorArray = $basicColorArray;
        return $this;
    }
    public function initHWH_0() {
        $this->animationFactoryInitializationVisitor->dx = \JR::i32(-(\JR::shr($this->animationFactoryInitializationVisitor->width, 2)));
        $this->animationFactoryInitializationVisitor->dy = \JR::i32(-(\JR::shr($this->animationFactoryInitializationVisitor->height, 2)));
        if (\org\allbinary\AndroidUtil::isAndroid_0()) {
            $this->animationFactoryInitializationVisitor->dx = \JR::i32($this->animationFactoryInitializationVisitor->dx + 3);
        }
    }
    public function getInstance_1($instanceId) {
        $sprite = $this->animationFactorySpriteScaleUtil->createImage_5($this->getImage_0(), $this->animationFactoryInitializationVisitor->width, $this->animationFactoryInitializationVisitor->height, $this->scaleProperties->scaleWidth, $this->scaleProperties->scaleHeight);
        if ((($this->animationFactoryInitializationVisitor->dx != 0) || ($this->animationFactoryInitializationVisitor->dy != 0))) {
            return (new \org\allbinary\animation\image\sprite\AdjustedSpriteIndexedAnimation())->jinit_AdjustedSpriteIndexedAnimation_6($sprite, $this->getImage_0(), $this->basicColorArray, $this->animationFactoryInitializationVisitor->dx, $this->animationFactoryInitializationVisitor->dy, $this->animationBehaviorFactory->getOrCreateInstance_0());
        } else {
            return (new \org\allbinary\animation\image\sprite\SpriteIndexedAnimation())->jinit_SpriteIndexedAnimation_4($sprite, $this->getImage_0(), $this->basicColorArray, $this->animationBehaviorFactory->getOrCreateInstance_0());
        }
    }
    public function getInstanceAnimation_1($animationInterface) {
        return $this->getInstance_1(0);
    }
}

\org\allbinary\animation\image\sprite\SpriteIndexedAnimationFactory::jclinit();

