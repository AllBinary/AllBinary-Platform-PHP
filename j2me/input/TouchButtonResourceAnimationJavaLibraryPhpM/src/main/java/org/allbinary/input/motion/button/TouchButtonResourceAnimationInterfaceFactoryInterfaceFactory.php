<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory extends \org\allbinary\animation\resource\BaseResourceAnimationInterfaceFactoryInterfaceFactory {
    public static $jci_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory) {
            return;
        }
        self::$jci_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory = true;
    }

    public function initFields_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory() {
        return $this;
    }
    public static function createFactory_0() {
        return (new \org\allbinary\input\motion\button\TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory())->jinit_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory_1('TouchButton Animations');
    }
    public function jinit_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory_1($name) {
        $this->jinit_BaseResourceAnimationInterfaceFactoryInterfaceFactory_4($name, \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0(), \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0(), \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0());
        $this->initFields_TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory();
        return $this;
    }
    public function init_1($level) {
        $this->initImageCache_2(\org\allbinary\image\ImageCacheFactory::getInstance_0(), $level);
    }
    public function initImageCache_2($imageCache, $level) {
        if ($this->isInitialized_0()) {
            return;
        }
        $portion = 140;
        $loadingString = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->toString_0())->append_1(' Loading: ')->toString_0();
        $index = 0;
        $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
        $progressCanvas->addPortion_3($portion, $loadingString, \JR::postInc($index, +1, 'INT'));
        $touchButtonBlankResource = \org\allbinary\input\motion\button\TouchButtonBlankResource::getInstance_0();
        $touchButtonGenericActionResource = \org\allbinary\input\motion\button\TouchButtonGenericActionResource::getInstance_0();
        $touchButtonStartResource = \org\allbinary\input\motion\button\TouchButtonStartResource::getInstance_0();
        $touchButtonUpResource = \org\allbinary\input\motion\button\TouchButtonUpResource::getInstance_0();
        $touchButtonDownResource = \org\allbinary\input\motion\button\TouchButtonDownResource::getInstance_0();
        $touchButtonTurnLeftResource = \org\allbinary\input\motion\button\TouchButtonTurnLeftResource::getInstance_0();
        $touchButtonTurnRightResource = \org\allbinary\input\motion\button\TouchButtonTurnRightResource::getInstance_0();
        $touchButtonStrafeLeftResource = \org\allbinary\input\motion\button\TouchButtonStrafeLeftResource::getInstance_0();
        $touchButtonStrafeRightResource = \org\allbinary\input\motion\button\TouchButtonStrafeRightResource::getInstance_0();
        $touchButtonBlankResourceImage = $imageCache->getWithKey_1($touchButtonBlankResource->RESOURCE);
        $touchButtonGenericActionResourceImage = $imageCache->getWithKey_1($touchButtonGenericActionResource->RESOURCE);
        $touchButtonStartResourceImage = $imageCache->getWithKey_1($touchButtonStartResource->RESOURCE);
        $touchButtonUpResourceImage = $imageCache->getWithKey_1($touchButtonUpResource->RESOURCE);
        $touchButtonDownResourceImage = $imageCache->getWithKey_1($touchButtonDownResource->RESOURCE);
        $touchButtonTurnLeftResourceImage = $imageCache->getWithKey_1($touchButtonTurnLeftResource->RESOURCE);
        $touchButtonTurnRightResourceImage = $imageCache->getWithKey_1($touchButtonTurnRightResource->RESOURCE);
        $touchButtonStrafeLeftResourceImage = $imageCache->getWithKey_1($touchButtonStrafeLeftResource->RESOURCE);
        $touchButtonStrafeRightResourceImage = $imageCache->getWithKey_1($touchButtonStrafeRightResource->RESOURCE);
        $nullAnimationFactory = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0();
        if (\org\allbinary\logic\system\os\OperatingSystemFactory::getInstance_0()->getOperatingSystemInstance_0()->isOverScan_0()) {
            $imageCache->getWithKey_1(\org\allbinary\input\motion\button\TouchButtonStartResource::getInstance_0()->HINT);
        }
        $progressCanvas->addPortion_3($portion, $loadingString, \JR::postInc($index, +1, 'INT'));
        $imageCompleteUtil = \org\allbinary\media\image\ImageCompleteUtil::getInstance_0();
        $progressCanvas->addPortion_3($portion, $loadingString, \JR::postInc($index, +1, 'INT'));
        $imageCompleteUtil->waitForImage_2($touchButtonBlankResourceImage, $touchButtonBlankResource->RESOURCE);
        $this->add_2($touchButtonBlankResource->RESOURCE, \org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory::createFactory_2($touchButtonBlankResourceImage, \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0()));
        $this->add_2($touchButtonBlankResource->HINT, $nullAnimationFactory);
        $progressCanvas->addPortion_3($portion, $loadingString, \JR::postInc($index, +1, 'INT'));
        $imageCompleteUtil->waitForImage_2($touchButtonGenericActionResourceImage, $touchButtonGenericActionResource->RESOURCE);
        $this->add_2($touchButtonGenericActionResource->RESOURCE, \org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory::createFactory_2($touchButtonGenericActionResourceImage, \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0()));
        $this->add_2($touchButtonGenericActionResource->HINT, $nullAnimationFactory);
        $progressCanvas->addPortion_3($portion, $loadingString, \JR::postInc($index, +1, 'INT'));
        $imageCompleteUtil->waitForImage_2($touchButtonStartResourceImage, $touchButtonStartResource->RESOURCE);
        $this->add_2($touchButtonStartResource->RESOURCE, \org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory::createFactory_2($touchButtonStartResourceImage, \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0()));
        $progressCanvas->addPortion_3($portion, $loadingString, \JR::postInc($index, +1, 'INT'));
        $imageCompleteUtil->waitForImage_2($touchButtonUpResourceImage, $touchButtonUpResource->RESOURCE);
        $this->add_2($touchButtonUpResource->RESOURCE, \org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory::createFactory_2($touchButtonUpResourceImage, \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0()));
        $this->add_2($touchButtonUpResource->HINT, $nullAnimationFactory);
        $progressCanvas->addPortion_3($portion, $loadingString, \JR::postInc($index, +1, 'INT'));
        $imageCompleteUtil->waitForImage_2($touchButtonDownResourceImage, $touchButtonDownResource->RESOURCE);
        $this->add_2($touchButtonDownResource->RESOURCE, \org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory::createFactory_2($touchButtonDownResourceImage, \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0()));
        $this->add_2($touchButtonDownResource->HINT, $nullAnimationFactory);
        $progressCanvas->addPortion_3($portion, $loadingString, \JR::postInc($index, +1, 'INT'));
        $imageCompleteUtil->waitForImage_2($touchButtonTurnLeftResourceImage, $touchButtonTurnLeftResource->RESOURCE);
        $this->add_2($touchButtonTurnLeftResource->RESOURCE, \org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory::createFactory_2($touchButtonTurnLeftResourceImage, \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0()));
        $this->add_2($touchButtonTurnLeftResource->HINT, $nullAnimationFactory);
        $progressCanvas->addPortion_3($portion, $loadingString, \JR::postInc($index, +1, 'INT'));
        $imageCompleteUtil->waitForImage_2($touchButtonTurnRightResourceImage, $touchButtonTurnRightResource->RESOURCE);
        $this->add_2($touchButtonTurnRightResource->RESOURCE, \org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory::createFactory_2($touchButtonTurnRightResourceImage, \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0()));
        $this->add_2($touchButtonTurnRightResource->HINT, $nullAnimationFactory);
        $progressCanvas->addPortion_3($portion, $loadingString, \JR::postInc($index, +1, 'INT'));
        $imageCompleteUtil->waitForImage_2($touchButtonStrafeLeftResourceImage, $touchButtonStrafeLeftResource->RESOURCE);
        $this->add_2($touchButtonStrafeLeftResource->RESOURCE, \org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory::createFactory_2($touchButtonStrafeLeftResourceImage, \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0()));
        $this->add_2($touchButtonStrafeLeftResource->HINT, $nullAnimationFactory);
        $progressCanvas->addPortion_3($portion, $loadingString, \JR::postInc($index, +1, 'INT'));
        $imageCompleteUtil->waitForImage_2($touchButtonStrafeRightResourceImage, $touchButtonStrafeRightResource->RESOURCE);
        $this->add_2($touchButtonStrafeRightResource->RESOURCE, \org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory::createFactory_2($touchButtonStrafeRightResourceImage, \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0()));
        $this->add_2($touchButtonStrafeRightResource->HINT, $nullAnimationFactory);
        if (\org\allbinary\logic\system\os\OperatingSystemFactory::getInstance_0()->getOperatingSystemInstance_0()->isOverScan_0()) {
            $touchButtonStartHintResource = $imageCache->getWithKey_1(\org\allbinary\input\motion\button\TouchButtonStartResource::getInstance_0()->HINT);
            $this->add_2($touchButtonStartResource->HINT, \org\allbinary\animation\image\sprite\OneRowSpriteIndexedAnimationFactory::createFactory_2($touchButtonStartHintResource, \org\allbinary\animation\AnimationBehaviorFactory::getInstance_0()));
        } else {
            $this->add_2($touchButtonStartResource->HINT, $nullAnimationFactory);
        }
        parent::init_1($level);
    }
    public function isLoadingLevel_1($level) {
        $resourceLoadingLevelFactory = \org\allbinary\game\resource\ResourceLoadingLevelFactory::getInstance_0();
        if (($level == $resourceLoadingLevelFactory->LOAD_TOUCH->getLevel_0())) {
            return true;
        } else {
            return parent::isLoadingLevel_1($level);
        }
    }
    public function isFeature_0() {
        if ((!\org\allbinary\game\configuration\feature\Features::getInstance_0()->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL))) {
            return true;
        } else {
            return false;
        }
    }
}

\org\allbinary\input\motion\button\TouchButtonResourceAnimationInterfaceFactoryInterfaceFactory::jclinit();

