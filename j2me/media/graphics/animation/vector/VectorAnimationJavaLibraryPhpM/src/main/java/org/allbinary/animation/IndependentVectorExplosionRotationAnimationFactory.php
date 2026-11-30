<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class IndependentVectorExplosionRotationAnimationFactory extends \java\lang\Object_ implements \org\allbinary\animation\ProceduralAnimationInterfaceFactoryInterface {
    public $framePoints = null;
    public $vectorInfo = null;
    public $basicColor = null;
    public $vectorAnimationFactoryInterface = null;
    public $vectorExplosionGenerator = null;
    public static $jci_IndependentVectorExplosionRotationAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_IndependentVectorExplosionRotationAnimationFactory) {
            return;
        }
        self::$jci_IndependentVectorExplosionRotationAnimationFactory = true;
    }

    public function initFields_IndependentVectorExplosionRotationAnimationFactory() {
        $this->framePoints = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_INT_ARRAY_ARRAY_ARRAY;
        $this->vectorExplosionGenerator = \org\allbinary\animation\VectorExplosionGenerator::getInstance_0();
        return $this;
    }
    public function jinit_IndependentVectorExplosionRotationAnimationFactory_3($vectorInfo, $basicColor, $vectorAnimationFactoryInterface) {
        $this->jinit_Object_0();
        $this->initFields_IndependentVectorExplosionRotationAnimationFactory();
        $this->vectorInfo = $vectorInfo;
        $this->basicColor = $basicColor;
        $this->vectorAnimationFactoryInterface = $vectorAnimationFactoryInterface;
        $this->init_0();
        return $this;
    }
    public function init_0() {
        $this->framePoints = \org\allbinary\animation\VectorRotationGenerator::getInstance_0()->getInstance_1($this->vectorInfo);
    }
    public function getInstanceAnimation_1($animationInterface) {
        $frame = 0;
        if (($animationInterface !== null)) {
            $rotationAnimationInterface = $animationInterface;
            $frame = $rotationAnimationInterface->getFrame_0();
        }
        $points = $this->vectorExplosionGenerator->getInstance_3($this->framePoints[$frame], 6, $this->vectorExplosionGenerator->ROTATION);
        return $this->vectorAnimationFactoryInterface->getInstance_2($points, $this->basicColor);
    }
}

\org\allbinary\animation\IndependentVectorExplosionRotationAnimationFactory::jclinit();

