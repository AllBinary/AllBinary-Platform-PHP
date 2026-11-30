<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class RotationAnimationFactory extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface, \org\allbinary\animation\ProceduralAnimationInterfaceFactoryInterface {
    public $totalAngle = 0;
    public $angleIncrement = 0;
    public static $jci_RotationAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_RotationAnimationFactory) {
            return;
        }
        self::$jci_RotationAnimationFactory = true;
    }

    public function initFields_RotationAnimationFactory() {
        return $this;
    }
    public static function createFactory_0() {
        $totalAngle = \org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE;
        return (new \org\allbinary\animation\RotationAnimationFactory())->jinit_RotationAnimationFactory_2($totalAngle, \JR::i16((\JR::idiv($totalAngle, \org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0()->getGameControlFidelity_0()))));
    }
    public function jinit_RotationAnimationFactory_2($totalAngle, $angleIncrement) {
        $this->jinit_Object_0();
        $this->initFields_RotationAnimationFactory();
        $this->totalAngle = $totalAngle;
        $this->angleIncrement = $angleIncrement;
        return $this;
    }
    public function getInstance_1($instanceId) {
        return \org\allbinary\animation\NullRotationAnimation::createTotalAngle_3(\org\allbinary\math\AngleInfo::getInstance_1($this->angleIncrement), $this->totalAngle, \org\allbinary\animation\AnimationBehavior::getInstance_0());
    }
    public function getInstanceAnimation_1($animationInterface) {
        return \org\allbinary\animation\NullRotationAnimation::createTotalAngle_3(\org\allbinary\math\AngleInfo::getInstance_1($this->angleIncrement), $this->totalAngle, \org\allbinary\animation\AnimationBehavior::getInstance_0());
    }
    public function setInitialScale_1($scaleProperties) {
    }
}

\org\allbinary\animation\RotationAnimationFactory::jclinit();

