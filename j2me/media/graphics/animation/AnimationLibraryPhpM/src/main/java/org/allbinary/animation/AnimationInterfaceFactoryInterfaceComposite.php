<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class AnimationInterfaceFactoryInterfaceComposite extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface {
    public $animationInterfaceFactoryInterfaceArray = null;
    public static $jci_AnimationInterfaceFactoryInterfaceComposite = false;

    public static function jclinit() {
        if (self::$jci_AnimationInterfaceFactoryInterfaceComposite) {
            return;
        }
        self::$jci_AnimationInterfaceFactoryInterfaceComposite = true;
    }

    public function initFields_AnimationInterfaceFactoryInterfaceComposite() {
        return $this;
    }
    public function jinit_AnimationInterfaceFactoryInterfaceComposite_1($basicAnimationInterfaceFactoryInterfaceArray) {
        $this->jinit_Object_0();
        $this->initFields_AnimationInterfaceFactoryInterfaceComposite();
        $this->animationInterfaceFactoryInterfaceArray = $basicAnimationInterfaceFactoryInterfaceArray;
        return $this;
    }
    public function getInstance_1($instanceId) {
        return \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
    }
    public function getAnimationInterfaceFactoryInterfaceArray_0() {
        return $this->animationInterfaceFactoryInterfaceArray;
    }
    public function setInitialScale_1($scaleProperties) {
    }
}

\org\allbinary\animation\AnimationInterfaceFactoryInterfaceComposite::jclinit();

