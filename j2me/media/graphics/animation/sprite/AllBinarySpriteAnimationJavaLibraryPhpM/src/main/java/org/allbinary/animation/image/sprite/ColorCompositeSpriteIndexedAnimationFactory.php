<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image\sprite;

class ColorCompositeSpriteIndexedAnimationFactory extends \org\allbinary\animation\image\BaseImageAnimationFactory implements \org\allbinary\animation\ProceduralAnimationInterfaceFactoryInterface {
    public $animationFactorySpriteScaleUtil = null;
    public $basicColorArray = null;
    public static $jci_ColorCompositeSpriteIndexedAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_ColorCompositeSpriteIndexedAnimationFactory) {
            return;
        }
        self::$jci_ColorCompositeSpriteIndexedAnimationFactory = true;
    }

    public function initFields_ColorCompositeSpriteIndexedAnimationFactory() {
        $this->animationFactorySpriteScaleUtil = \org\allbinary\image\sprite\AnimationFactorySpriteScaleUtil::getInstance_0();
        return $this;
    }
    public function jinit_ColorCompositeSpriteIndexedAnimationFactory_5($image, $basicColorArray, $width, $height, $animationBehaviorFactory) {
        $this->jinit_BaseImageAnimationFactory_7($image, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), $width, $height, 0, 0, $animationBehaviorFactory);
        $this->initFields_ColorCompositeSpriteIndexedAnimationFactory();
        $this->basicColorArray = $basicColorArray;
        return $this;
    }
    public function getInstance_1($instanceId) {
        $sprite = $this->animationFactorySpriteScaleUtil->createImage_5($this->getImage_0(), $this->animationFactoryInitializationVisitor->width, $this->animationFactoryInitializationVisitor->height, $this->scaleProperties->scaleWidth, $this->scaleProperties->scaleHeight);
        return (new \org\allbinary\animation\image\sprite\SpriteIndexedAnimation())->jinit_SpriteIndexedAnimation_4($sprite, $this->getImage_0(), $this->basicColorArray, $this->animationBehaviorFactory->getOrCreateInstance_0());
    }
    public function getInstanceAnimation_1($animationInterface) {
        return $this->getInstance_1(0);
    }
}

\org\allbinary\animation\image\sprite\ColorCompositeSpriteIndexedAnimationFactory::jclinit();

