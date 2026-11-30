<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class VectorExplosionAnimationFactory extends \java\lang\Object_ implements \org\allbinary\animation\ProceduralAnimationInterfaceFactoryInterface {
    public $vectorExplosionGenerator = null;
    public $basicColor = null;
    public $animationBehaviorFactory = null;
    public static $jci_VectorExplosionAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_VectorExplosionAnimationFactory) {
            return;
        }
        self::$jci_VectorExplosionAnimationFactory = true;
    }

    public function initFields_VectorExplosionAnimationFactory() {
        $this->vectorExplosionGenerator = \org\allbinary\animation\VectorExplosionGenerator::getInstance_0();
        $this->basicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE;
        return $this;
    }
    public function jinit_VectorExplosionAnimationFactory_2($basicColor, $animationBehaviorFactory) {
        $this->jinit_Object_0();
        $this->initFields_VectorExplosionAnimationFactory();
        $this->animationBehaviorFactory = $animationBehaviorFactory;
        $this->setBasicColorP_1($basicColor);
        return $this;
    }
    public function getInstanceAnimation_1($animationInterface) {
        $vectorRotationAnimationInterface = $animationInterface;
        $frame = $vectorRotationAnimationInterface->getFrame_0();
        $framePoints = $vectorRotationAnimationInterface->getPoints_1($frame);
        $points = $this->vectorExplosionGenerator->getInstance_3($framePoints, 6, $this->vectorExplosionGenerator->ROTATION);
        return (new \org\allbinary\animation\VectorRotationAnimation())->jinit_VectorRotationAnimation_3($points, $this->getBasicColorP_0(), $this->animationBehaviorFactory->getOrCreateInstance_0());
    }
    public function setBasicColorP_1($basicColor) {
        $this->basicColor = $basicColor;
    }
    public function getBasicColorP_0() {
        return $this->basicColor;
    }
}

\org\allbinary\animation\VectorExplosionAnimationFactory::jclinit();

