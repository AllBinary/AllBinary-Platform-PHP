<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class NullSpecialAnimationFactory extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface, \org\allbinary\animation\ProceduralAnimationInterfaceFactoryInterface {
    public static $jci_NullSpecialAnimationFactory = false;
    public static $NULL_SPECIAL_ANIMATION_FACTORY = null;

    public static function jclinit() {
        if (self::$jci_NullSpecialAnimationFactory) {
            return;
        }
        self::$jci_NullSpecialAnimationFactory = true;
        self::$NULL_SPECIAL_ANIMATION_FACTORY = (new \org\allbinary\animation\NullSpecialAnimationFactory())->jinit_NullSpecialAnimationFactory_0();
    }

    public function initFields_NullSpecialAnimationFactory() {
        return $this;
    }
    public function jinit_NullSpecialAnimationFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_NullSpecialAnimationFactory();
        return $this;
    }
    public static function getFactoryInstance_0() {
        return self::$NULL_SPECIAL_ANIMATION_FACTORY;
    }
    public function getInstance_1($instanceId) {
        return \org\allbinary\animation\special\SpecialAnimation::getInstance_0();
    }
    public function getInstanceAnimation_1($animationInterface) {
        return \org\allbinary\animation\special\SpecialAnimation::getInstance_0();
    }
    public function setInitialScale_1($scaleProperties) {
    }
}

\org\allbinary\animation\NullSpecialAnimationFactory::jclinit();

