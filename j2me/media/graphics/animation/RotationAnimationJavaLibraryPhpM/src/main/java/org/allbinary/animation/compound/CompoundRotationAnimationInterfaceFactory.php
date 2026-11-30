<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\compound;

class CompoundRotationAnimationInterfaceFactory extends \org\allbinary\animation\compound\CompoundAnimationInterfaceFactory {
    public static $jci_CompoundRotationAnimationInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_CompoundRotationAnimationInterfaceFactory) {
            return;
        }
        self::$jci_CompoundRotationAnimationInterfaceFactory = true;
    }

    public function initFields_CompoundRotationAnimationInterfaceFactory() {
        return $this;
    }
    public function jinit_CompoundRotationAnimationInterfaceFactory_2($basicAnimationInterfaceFactoryInterfaceArray, $animationBehaviorFactory) {
        $this->jinit_CompoundAnimationInterfaceFactory_2($basicAnimationInterfaceFactoryInterfaceArray, $animationBehaviorFactory);
        $this->initFields_CompoundRotationAnimationInterfaceFactory();
        if ((\JR::same($animationBehaviorFactory, \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0()))) {
            \org\allbinary\logic\communication\log\ForcedLogUtil::log_2('Using default AnimationBehaviorFactory with IndexedAnimationFactory', $this);
        }
        return $this;
    }
    public function createArray_1($size) {
        return \JR::newArray($size, null);
    }
    public function createAnimation_1($animationInterfaceArray) {
        return (new \org\allbinary\animation\compound\CompoundRotationAnimation())->jinit_CompoundRotationAnimation_2($animationInterfaceArray, $this->animationBehaviorFactory->getOrCreateInstance_0());
    }
}

\org\allbinary\animation\compound\CompoundRotationAnimationInterfaceFactory::jclinit();

