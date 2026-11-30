<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AllBinaryScreenRelationalImageAnimationInterfaceFactory extends \org\allbinary\animation\image\BaseImageAnimationFactory {
    public $lastImage = null;
    public static $jci_AllBinaryScreenRelationalImageAnimationInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryScreenRelationalImageAnimationInterfaceFactory) {
            return;
        }
        self::$jci_AllBinaryScreenRelationalImageAnimationInterfaceFactory = true;
    }

    public function initFields_AllBinaryScreenRelationalImageAnimationInterfaceFactory() {
        $this->lastImage = \javax\microedition\lcdui\NullImage::$NULL_IMAGE;
        return $this;
    }
    public function jinit_AllBinaryScreenRelationalImageAnimationInterfaceFactory_2($image, $animationBehaviorFactory) {
        $this->jinit_BaseImageAnimationFactory_7($image, \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0(), 0, 0, 0, 0, $animationBehaviorFactory);
        $this->initFields_AllBinaryScreenRelationalImageAnimationInterfaceFactory();
        if ((!\JR::same($this->lastImage, \javax\microedition\lcdui\NullImage::$NULL_IMAGE))) {
            $androidImageInterface = $this->lastImage;
            $androidImageInterface->getBitmap_0()->recycle_0();
        }
        $scale = \org\allbinary\graphics\displayable\ScreenRelationalUtil::getInstance_0()->getScaleImage_1($image);
        $this->lastImage = \org\allbinary\media\image\ImageScaleUtil::getInstance_0()->createImage_5(\org\allbinary\image\GameFeatureImageCacheFactory::getInstance_0(), $this->getImage_0(), $scale, $scale, false);
        return $this;
    }
    public function getInstance_1($instanceId) {
        return (new \org\allbinary\animation\image\ImageAnimation())->jinit_ImageAnimation_2($this->lastImage, $this->animationBehaviorFactory->getOrCreateInstance_0());
    }
}

\org\allbinary\animation\image\AllBinaryScreenRelationalImageAnimationInterfaceFactory::jclinit();

