<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\compound;

class AutoCompoundRotationAnimationInterfaceFactory extends \org\allbinary\animation\compound\CompoundAnimationInterfaceFactory {
    public static $jci_AutoCompoundRotationAnimationInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_AutoCompoundRotationAnimationInterfaceFactory) {
            return;
        }
        self::$jci_AutoCompoundRotationAnimationInterfaceFactory = true;
    }

    public function initFields_AutoCompoundRotationAnimationInterfaceFactory() {
        return $this;
    }
    public function jinit_AutoCompoundRotationAnimationInterfaceFactory_2($basicAnimationInterfaceFactoryInterfaceArray, $animationBehaviorFactory) {
        $this->jinit_CompoundAnimationInterfaceFactory_2($basicAnimationInterfaceFactoryInterfaceArray, $animationBehaviorFactory);
        $this->initFields_AutoCompoundRotationAnimationInterfaceFactory();
        return $this;
    }
    public function createArray_1($size) {
        return \JR::newArray($size, null);
    }
    public function createAnimation_1($animationInterfaceArray) {
        return (new \org\allbinary\animation\compound\AutoCompoundRotationAnimation())->jinit_AutoCompoundRotationAnimation_2($animationInterfaceArray, $this->animationBehaviorFactory->getOrCreateInstance_0());
    }
}

\org\allbinary\animation\compound\AutoCompoundRotationAnimationInterfaceFactory::jclinit();

