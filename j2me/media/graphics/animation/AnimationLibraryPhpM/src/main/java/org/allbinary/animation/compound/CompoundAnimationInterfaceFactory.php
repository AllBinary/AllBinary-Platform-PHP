<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\compound;

class CompoundAnimationInterfaceFactory extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface {
    public $basicAnimationInterfaceFactoryInterfaceArrayP = null;
    public $animationBehaviorFactory = null;
    public static $jci_CompoundAnimationInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_CompoundAnimationInterfaceFactory) {
            return;
        }
        self::$jci_CompoundAnimationInterfaceFactory = true;
    }

    public function initFields_CompoundAnimationInterfaceFactory() {
        return $this;
    }
    public function jinit_CompoundAnimationInterfaceFactory_2($basicAnimationInterfaceFactoryInterfaceArray, $animationBehaviorFactory) {
        $this->jinit_Object_0();
        $this->initFields_CompoundAnimationInterfaceFactory();
        $this->basicAnimationInterfaceFactoryInterfaceArrayP = $basicAnimationInterfaceFactoryInterfaceArray;
        $this->animationBehaviorFactory = $animationBehaviorFactory;
        return $this;
    }
    public function getInstance_1($instanceId) {
        $size = \count($this->basicAnimationInterfaceFactoryInterfaceArrayP);
        $animationInterfaceArray = $this->createArray_1($size);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $animationInterfaceArray[$index] = $this->basicAnimationInterfaceFactoryInterfaceArrayP[$index]->getInstance_1($instanceId);
        }
        return $this->createAnimation_1($animationInterfaceArray);
    }
    public function createArray_1($size) {
        return \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->EMPTY_ARRAY;
    }
    public function createAnimation_1($animationInterfaceArray) {
        return \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
    }
    public function getBasicAnimationInterfaceFactoryInterfaceArray_0() {
        return $this->basicAnimationInterfaceFactoryInterfaceArrayP;
    }
    public function setInitialScale_1($scaleProperties) {
        $size = \count($this->basicAnimationInterfaceFactoryInterfaceArrayP);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->basicAnimationInterfaceFactoryInterfaceArrayP[$index]->setInitialScale_1($scaleProperties);
        }
    }
}

\org\allbinary\animation\compound\CompoundAnimationInterfaceFactory::jclinit();

