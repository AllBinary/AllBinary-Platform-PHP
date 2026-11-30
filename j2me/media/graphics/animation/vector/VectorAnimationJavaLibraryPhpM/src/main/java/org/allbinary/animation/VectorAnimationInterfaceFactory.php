<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class VectorAnimationInterfaceFactory extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface {
    public $currentPoints = null;
    public $basicColor = null;
    public $animationBehaviorFactory = null;
    public static $jci_VectorAnimationInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_VectorAnimationInterfaceFactory) {
            return;
        }
        self::$jci_VectorAnimationInterfaceFactory = true;
    }

    public function initFields_VectorAnimationInterfaceFactory() {
        $this->basicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE;
        return $this;
    }
    public function jinit_VectorAnimationInterfaceFactory_3($currentPoints, $basicColor, $animationBehaviorFactory) {
        $this->jinit_Object_0();
        $this->initFields_VectorAnimationInterfaceFactory();
        $this->currentPoints = $currentPoints;
        $this->setBasicColorP_1($basicColor);
        $this->animationBehaviorFactory = $animationBehaviorFactory;
        return $this;
    }
    public function getInstance_1($instanceId) {
        return (new \org\allbinary\animation\VectorAnimation())->jinit_VectorAnimation_3($this->currentPoints, $this->getBasicColorP_0(), $this->animationBehaviorFactory->getOrCreateInstance_0());
    }
    public function setBasicColorP_1($basicColor) {
        $this->basicColor = $basicColor;
    }
    public function getBasicColorP_0() {
        return $this->basicColor;
    }
    public function setInitialScale_1($scaleProperties) {
    }
}

\org\allbinary\animation\VectorAnimationInterfaceFactory::jclinit();

