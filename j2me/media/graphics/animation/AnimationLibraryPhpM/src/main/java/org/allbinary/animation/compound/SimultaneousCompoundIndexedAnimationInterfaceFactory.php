<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\compound;

class SimultaneousCompoundIndexedAnimationInterfaceFactory extends \org\allbinary\animation\compound\CompoundAnimationInterfaceFactory {
    public static $jci_SimultaneousCompoundIndexedAnimationInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_SimultaneousCompoundIndexedAnimationInterfaceFactory) {
            return;
        }
        self::$jci_SimultaneousCompoundIndexedAnimationInterfaceFactory = true;
    }

    public function initFields_SimultaneousCompoundIndexedAnimationInterfaceFactory() {
        return $this;
    }
    public function jinit_SimultaneousCompoundIndexedAnimationInterfaceFactory_2($basicAnimationInterfaceFactoryInterfaceArray, $animationBehaviorFactory) {
        $this->jinit_CompoundAnimationInterfaceFactory_2($basicAnimationInterfaceFactoryInterfaceArray, $animationBehaviorFactory);
        $this->initFields_SimultaneousCompoundIndexedAnimationInterfaceFactory();
        return $this;
    }
    public function createArray_1($size) {
        return \JR::newArray($size, null);
    }
    public function createAnimation_1($animationArray) {
        return (new \org\allbinary\animation\compound\SimultaneousCompoundIndexedAnimation())->jinit_SimultaneousCompoundIndexedAnimation_2($animationArray, $this->animationBehaviorFactory->getOrCreateInstance_0());
    }
}

\org\allbinary\animation\compound\SimultaneousCompoundIndexedAnimationInterfaceFactory::jclinit();

