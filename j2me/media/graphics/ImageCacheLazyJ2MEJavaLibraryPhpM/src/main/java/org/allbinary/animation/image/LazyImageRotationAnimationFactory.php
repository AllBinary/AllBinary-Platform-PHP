<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class LazyImageRotationAnimationFactory extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface {
    public $layoutIndex = 0;
    public $animationInterfaceFactoryInterface = null;
    public $scaleProperties = null;
    public static $jci_LazyImageRotationAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_LazyImageRotationAnimationFactory) {
            return;
        }
        self::$jci_LazyImageRotationAnimationFactory = true;
    }

    public function initFields_LazyImageRotationAnimationFactory() {
        $this->scaleProperties = \org\allbinary\media\ScaleProperties::$instance;
        return $this;
    }
    public function jinit_LazyImageRotationAnimationFactory_3($layoutIndex, $associatedLazyAnimationId, $animationInterfaceFactoryInterface) {
        $this->jinit_Object_0();
        $this->initFields_LazyImageRotationAnimationFactory();
        $this->layoutIndex = $layoutIndex;
        $this->animationInterfaceFactoryInterface = $animationInterfaceFactoryInterface;
        \org\allbinary\image\ImageCacheFactory::getInstance_0()->hasAnyLazyAnimationFactories = true;
        if ((\JR::same($this->animationInterfaceFactoryInterface->animationBehaviorFactory, \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0()))) {
            \org\allbinary\logic\communication\log\ForcedLogUtil::log_2('Using default AnimationBehaviorFactory with IndexedAnimationFactory', $this);
        }
        return $this;
    }
    public function getInstance_1($instanceId) {
        if ($this->animationInterfaceFactoryInterface->getImage_0()->isReady_0()) {
            $this->animationInterfaceFactoryInterface->setInitialScale_1($this->scaleProperties);
            return $this->animationInterfaceFactoryInterface->getInstance_1($instanceId);
        } else {
            return (new \org\allbinary\animation\image\LazyImageRotationAnimation())->jinit_LazyImageRotationAnimation_5($this->layoutIndex, $instanceId, $this->scaleProperties, $this->animationInterfaceFactoryInterface, $this->animationInterfaceFactoryInterface->animationBehaviorFactory->getOrCreateInstance_0());
        }
    }
    public function setInitialScale_1($scaleProperties) {
        $this->scaleProperties = $scaleProperties;
    }
}

\org\allbinary\animation\image\LazyImageRotationAnimationFactory::jclinit();

