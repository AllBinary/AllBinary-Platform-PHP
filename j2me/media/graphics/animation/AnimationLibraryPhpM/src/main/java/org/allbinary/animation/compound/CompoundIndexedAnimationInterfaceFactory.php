<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\compound;

class CompoundIndexedAnimationInterfaceFactory extends \org\allbinary\animation\compound\CompoundAnimationInterfaceFactory {
    public static $jci_CompoundIndexedAnimationInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_CompoundIndexedAnimationInterfaceFactory) {
            return;
        }
        self::$jci_CompoundIndexedAnimationInterfaceFactory = true;
    }

    public function initFields_CompoundIndexedAnimationInterfaceFactory() {
        return $this;
    }
    public function jinit_CompoundIndexedAnimationInterfaceFactory_2($basicAnimationInterfaceFactoryInterfaceArray, $animationBehaviorFactory) {
        $this->jinit_CompoundAnimationInterfaceFactory_2($basicAnimationInterfaceFactoryInterfaceArray, $animationBehaviorFactory);
        $this->initFields_CompoundIndexedAnimationInterfaceFactory();
        return $this;
    }
    public function createArray_1($size) {
        return \JR::newArray($size, null);
    }
    public function createAnimation_1($animationArray) {
        return (new \org\allbinary\animation\compound\CompoundIndexedAnimation())->jinit_CompoundIndexedAnimation_2($animationArray, $this->animationBehaviorFactory->getOrCreateInstance_0());
    }
}

\org\allbinary\animation\compound\CompoundIndexedAnimationInterfaceFactory::jclinit();

