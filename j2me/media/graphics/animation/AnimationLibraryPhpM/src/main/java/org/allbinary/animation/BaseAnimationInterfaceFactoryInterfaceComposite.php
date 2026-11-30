<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class BaseAnimationInterfaceFactoryInterfaceComposite extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface {
    public $basicAnimationInterfaceFactoryInterfaceArray = null;
    public static $jci_BaseAnimationInterfaceFactoryInterfaceComposite = false;

    public static function jclinit() {
        if (self::$jci_BaseAnimationInterfaceFactoryInterfaceComposite) {
            return;
        }
        self::$jci_BaseAnimationInterfaceFactoryInterfaceComposite = true;
    }

    public function initFields_BaseAnimationInterfaceFactoryInterfaceComposite() {
        return $this;
    }
    public function jinit_BaseAnimationInterfaceFactoryInterfaceComposite_1($basicAnimationInterfaceFactoryInterfaceArray) {
        $this->jinit_Object_0();
        $this->initFields_BaseAnimationInterfaceFactoryInterfaceComposite();
        $this->basicAnimationInterfaceFactoryInterfaceArray = $basicAnimationInterfaceFactoryInterfaceArray;
        return $this;
    }
    public function getInstance_1($instanceId) {
        return \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
    }
    public function getBasicAnimationInterfaceFactoryInterfaceArray_0() {
        return $this->basicAnimationInterfaceFactoryInterfaceArray;
    }
    public function setBasicAnimationInterfaceFactoryInterfaceArray_1($basicAnimationInterfaceFactoryInterfaceArray) {
        $this->basicAnimationInterfaceFactoryInterfaceArray = $basicAnimationInterfaceFactoryInterfaceArray;
    }
    public function setInitialScale_1($scaleProperties) {
    }
}

\org\allbinary\animation\BaseAnimationInterfaceFactoryInterfaceComposite::jclinit();

