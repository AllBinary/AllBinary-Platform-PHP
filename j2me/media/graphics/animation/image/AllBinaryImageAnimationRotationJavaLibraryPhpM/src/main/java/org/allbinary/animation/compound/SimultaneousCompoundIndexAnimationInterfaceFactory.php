<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\compound;

class SimultaneousCompoundIndexAnimationInterfaceFactory extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface {
    public $basicAnimationInterfaceFactoryInterfaceArray = null;
    public $animationBehaviorFactory = null;
    public static $jci_SimultaneousCompoundIndexAnimationInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_SimultaneousCompoundIndexAnimationInterfaceFactory) {
            return;
        }
        self::$jci_SimultaneousCompoundIndexAnimationInterfaceFactory = true;
    }

    public function initFields_SimultaneousCompoundIndexAnimationInterfaceFactory() {
        return $this;
    }
    public function jinit_SimultaneousCompoundIndexAnimationInterfaceFactory_2($basicAnimationInterfaceFactoryInterfaceArray, $animationBehaviorFactory) {
        $this->jinit_Object_0();
        $this->initFields_SimultaneousCompoundIndexAnimationInterfaceFactory();
        $this->basicAnimationInterfaceFactoryInterfaceArray = $basicAnimationInterfaceFactoryInterfaceArray;
        $this->animationBehaviorFactory = $animationBehaviorFactory;
        return $this;
    }
    public function getInstance_1($instanceId) {
        $size = \count($this->basicAnimationInterfaceFactoryInterfaceArray);
        $animationInterfaceArray = \JR::newArray($size, null);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $animationInterfaceArray[$index] = $this->basicAnimationInterfaceFactoryInterfaceArray[$index]->getInstance_1($instanceId);
        }
        return $this->getOrCreate_1($animationInterfaceArray);
    }
    public function getOrCreate_1($animationInterfaceArray) {
        return (new \org\allbinary\animation\compound\SimultaneousCompoundIndexAnimation())->jinit_SimultaneousCompoundIndexAnimation_2($animationInterfaceArray, $this->animationBehaviorFactory->getOrCreateInstance_0());
    }
    public function getBasicAnimationInterfaceFactoryInterfaceArray_0() {
        return $this->basicAnimationInterfaceFactoryInterfaceArray;
    }
    public function setInitialScale_1($scaleProperties) {
    }
}

\org\allbinary\animation\compound\SimultaneousCompoundIndexAnimationInterfaceFactory::jclinit();

