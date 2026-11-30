<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image\sprite;

class OneRowSpriteIndexedAnimationFactory extends \org\allbinary\animation\image\BaseImageAnimationFactory {
    public $animationFactorySpriteScaleUtil = null;
    public static $jci_OneRowSpriteIndexedAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_OneRowSpriteIndexedAnimationFactory) {
            return;
        }
        self::$jci_OneRowSpriteIndexedAnimationFactory = true;
    }

    public function initFields_OneRowSpriteIndexedAnimationFactory() {
        $this->animationFactorySpriteScaleUtil = \org\allbinary\image\sprite\AnimationFactorySpriteScaleUtil::getInstance_0();
        return $this;
    }
    public static function createFactoryDX_3($image, $dx, $animationBehaviorFactory) {
        $oneRowSpriteIndexedAnimationFactory = (new \org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory())->jinit_OneRowSpriteIndexedAnimationFactory_7($image, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $image->getHeight_0(), $image->getHeight_0(), 0, 0, $animationBehaviorFactory);
        $oneRowSpriteIndexedAnimationFactory->initW_1($dx);
        return $oneRowSpriteIndexedAnimationFactory;
    }
    public static function createFactoryDXY_4($image, $dx, $dy, $animationBehaviorFactory) {
        $oneRowSpriteIndexedAnimationFactory = (new \org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory())->jinit_OneRowSpriteIndexedAnimationFactory_7($image, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $image->getHeight_0(), $image->getHeight_0(), 0, 0, $animationBehaviorFactory);
        $oneRowSpriteIndexedAnimationFactory->init_2($dx, $dy);
        return $oneRowSpriteIndexedAnimationFactory;
    }
    public static function createFactoryWH_4($image, $width, $height, $animationBehaviorFactory) {
        return (new \org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory())->jinit_OneRowSpriteIndexedAnimationFactory_7($image, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $width, $height, 0, 0, $animationBehaviorFactory);
    }
    public static function createFactory_2($image, $animationBehaviorFactory) {
        return (new \org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory())->jinit_OneRowSpriteIndexedAnimationFactory_7($image, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $image->getHeight_0(), $image->getHeight_0(), 0, 0, $animationBehaviorFactory);
    }
    public function jinit_OneRowSpriteIndexedAnimationFactory_7($image, $sequenceArray, $width, $height, $dx, $dy, $animationBehaviorFactory) {
        $this->jinit_BaseImageAnimationFactory_7($image, $sequenceArray, $width, $height, $dx, $dy, $animationBehaviorFactory);
        $this->initFields_OneRowSpriteIndexedAnimationFactory();
        return $this;
    }
    public function init_2($dx, $dy) {
        $this->animationFactoryInitializationVisitor->dx = $dx;
        $this->animationFactoryInitializationVisitor->dy = $dy;
    }
    public function initW_1($dx) {
        $this->init_2($dx, 0);
        $this->animationFactoryInitializationVisitor->dx = \JR::i32($this->animationFactoryInitializationVisitor->dx + \JR::i32(-(\JR::shr($this->animationFactoryInitializationVisitor->width, 2))));
    }
    public function getInstance_1($instanceId) {
        $sprite = $this->animationFactorySpriteScaleUtil->createImage_5($this->getImage_0(), $this->animationFactoryInitializationVisitor->width, $this->animationFactoryInitializationVisitor->height, $this->scaleProperties->scaleWidth, $this->scaleProperties->scaleHeight);
        if ((($this->animationFactoryInitializationVisitor->dx != 0) || ($this->animationFactoryInitializationVisitor->dy != 0))) {
            return (new \org\allbinary\animation\image\sprite\AdjustedSpriteIndexedAnimation())->jinit_AdjustedSpriteIndexedAnimation_6($sprite, $this->getImage_0(), \org\allbinary\graphics\color\BasicColorUtil::getInstance_0()->ZERO_ARRAY, $this->animationFactoryInitializationVisitor->dx, $this->animationFactoryInitializationVisitor->dy, $this->animationBehaviorFactory->getOrCreateInstance_0());
        } else {
            return (new \org\allbinary\animation\image\sprite\SpriteIndexedAnimation())->jinit_SpriteIndexedAnimation_4($sprite, $this->getImage_0(), \org\allbinary\graphics\color\BasicColorUtil::getInstance_0()->ZERO_ARRAY, $this->animationBehaviorFactory->getOrCreateInstance_0());
        }
    }
}

\org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory::jclinit();

