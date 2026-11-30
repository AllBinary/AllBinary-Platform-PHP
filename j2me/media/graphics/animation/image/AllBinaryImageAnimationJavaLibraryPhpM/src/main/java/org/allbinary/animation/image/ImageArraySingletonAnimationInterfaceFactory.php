<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ImageArraySingletonAnimationInterfaceFactory extends \org\allbinary\animation\SingletonAnimationInterfaceFactory {
    public static $jci_ImageArraySingletonAnimationInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_ImageArraySingletonAnimationInterfaceFactory) {
            return;
        }
        self::$jci_ImageArraySingletonAnimationInterfaceFactory = true;
    }

    public function initFields_ImageArraySingletonAnimationInterfaceFactory() {
        return $this;
    }
    public function jinit_ImageArraySingletonAnimationInterfaceFactory_1($imageArray) {
        $this->jinit_SingletonAnimationInterfaceFactory_1((new \org\allbinary\animation\image\ImageArrayAnimation())->jinit_ImageArrayAnimation_2($imageArray, \org\allbinary\animation\AnimationBehavior::getInstance_0()));
        $this->initFields_ImageArraySingletonAnimationInterfaceFactory();
        return $this;
    }
}

\org\allbinary\animation\image\ImageArraySingletonAnimationInterfaceFactory::jclinit();

