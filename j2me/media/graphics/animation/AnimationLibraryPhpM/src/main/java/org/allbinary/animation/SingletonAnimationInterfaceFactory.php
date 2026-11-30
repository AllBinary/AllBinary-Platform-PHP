<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class SingletonAnimationInterfaceFactory extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface, \org\allbinary\animation\ProceduralAnimationInterfaceFactoryInterface {
    public $animationInterface = null;
    public static $jci_SingletonAnimationInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_SingletonAnimationInterfaceFactory) {
            return;
        }
        self::$jci_SingletonAnimationInterfaceFactory = true;
    }

    public function initFields_SingletonAnimationInterfaceFactory() {
        return $this;
    }
    public function jinit_SingletonAnimationInterfaceFactory_1($animationInterface) {
        $this->jinit_Object_0();
        $this->initFields_SingletonAnimationInterfaceFactory();
        $this->animationInterface = $animationInterface;
        return $this;
    }
    public function getInstance_1($instanceId) {
        return $this->animationInterface;
    }
    public function getInstanceAnimation_1($animationInterface) {
        return $this->animationInterface;
    }
    public function setInitialScale_1($scaleProperties) {
    }
}

\org\allbinary\animation\SingletonAnimationInterfaceFactory::jclinit();

