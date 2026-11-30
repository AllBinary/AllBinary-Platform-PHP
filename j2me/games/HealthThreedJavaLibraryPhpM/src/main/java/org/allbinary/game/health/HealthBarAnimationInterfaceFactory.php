<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\health;

class HealthBarAnimationInterfaceFactory extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface, \org\allbinary\animation\ProceduralAnimationInterfaceFactoryInterface {
    public static $jci_HealthBarAnimationInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_HealthBarAnimationInterfaceFactory) {
            return;
        }
        self::$jci_HealthBarAnimationInterfaceFactory = true;
    }

    public function initFields_HealthBarAnimationInterfaceFactory() {
        return $this;
    }
    public function jinit_HealthBarAnimationInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_HealthBarAnimationInterfaceFactory();
        return $this;
    }
    public function getInstanceByLocation_2($layerInterface, $location) {
        return (new \org\allbinary\game\health\HealthBarThreedAnimation())->jinit_HealthBarThreedAnimation_2($layerInterface, $location);
    }
    public function getInstance_1($instanceId) {
        return null;
    }
    public function getInstanceAnimation_1($animationInterface) {
        return null;
    }
    public function setInitialScale_1($scaleProperties) {
    }
}

\org\allbinary\game\health\HealthBarAnimationInterfaceFactory::jclinit();

