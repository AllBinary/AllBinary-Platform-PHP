<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\init;

class BaseGameInitialization extends \java\lang\Object_ implements \org\allbinary\game\init\GameInitializationInterface {
    public $resourceInitializationArray = null;
    public $portion = 0;
    public $initialized = false;
    public $EARLY_RESOURCES = 0;
    public $GAME_RESOURCES = 0;
    public $EARLY_CHANGABLE_RESOURCES = 0;
    public $GAME_CHANGABLE_RESOURCES = 0;
    public $gameInitialized = false;
    public $allLoaded = false;
    public static $jci_BaseGameInitialization = false;
    public static $NULL_BASE_GAME_INITIALIZATION = null;

    public static function jclinit() {
        if (self::$jci_BaseGameInitialization) {
            return;
        }
        self::$jci_BaseGameInitialization = true;
        self::$NULL_BASE_GAME_INITIALIZATION = (new \org\allbinary\game\init\BaseGameInitialization())->jinit_BaseGameInitialization_2(\JR::newArray(0, null), 0);
    }

    public function initFields_BaseGameInitialization() {
        $this->EARLY_RESOURCES = 0;
        $this->GAME_RESOURCES = 1;
        $this->EARLY_CHANGABLE_RESOURCES = 2;
        $this->GAME_CHANGABLE_RESOURCES = 3;
        return $this;
    }
    public function jinit_BaseGameInitialization_2($resourceInitializationArray, $portion) {
        $this->jinit_Object_0();
        $this->initFields_BaseGameInitialization();
        $this->resourceInitializationArray = $resourceInitializationArray;
        $this->portion = $portion;
        return $this;
    }
    public function initKey_1($portion) {
    }
    public function initKeyMapping_2($abeClientInformation, $portion) {
        if (\org\allbinary\game\configuration\event\ChangedGameFeatureListener::getInstance_0()->isChangedFeature_1(\org\allbinary\game\configuration\feature\InputFeatureFactory::getInstance_0()->INPUT_MAPPING)) {
            \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->init_1($abeClientInformation);
            \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0()->addNormalPortion_2(50, 'Game Keys');
            \org\allbinary\game\configuration\event\ChangedGameFeatureListener::getInstance_0()->remove_1(\org\allbinary\game\configuration\feature\InputFeatureFactory::getInstance_0()->INPUT_MAPPING);
        }
    }
    public function init_3($abeClientInformation, $commandListener, $level) {
        $resourceLoadingLevelFactory = \org\allbinary\game\resource\ResourceLoadingLevelFactory::getInstance_0();
        if (((!$this->isInitialized_0()) && ((($level == $resourceLoadingLevelFactory->LOAD_ALL->getLevel_0()) || ($level == $resourceLoadingLevelFactory->LOAD_EARLY->getLevel_0()))))) {
            $localPortion = 40;
            if (($level == $resourceLoadingLevelFactory->LOAD_EARLY->getLevel_0())) {
                $localPortion = 8;
            }
            $this->setInitialized_1(true);
            $this->initKey_1($this->getPortion_0());
            $this->initKeyMapping_2($abeClientInformation, $this->getPortion_0());
            \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0()->init_0();
            $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
            $progressCanvas->addNormalPortion_2($localPortion, 'Game Key Events');
            \org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->init_1(\org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->getInputMapping_0());
            \org\allbinary\input\motion\button\CancelTouchButtonInputFactory::getInstance_0();
            $progressCanvas->addNormalPortion_2($localPortion, 'Touch Input');
            \org\allbinary\input\motion\CompleteMotionGestureInputToGameMotionGestureInput::getInstance_0()->init_0();
            $progressCanvas->addNormalPortion_2($localPortion, 'Motion Input');
            \org\allbinary\image\GameFeatureImageCacheFactory::init_0();
            $progressCanvas->addNormalPortion_2($localPortion, 'Image Cache');
            $this->resourceInitializationArray[$this->EARLY_RESOURCES]->init_0();
        }
    }
    public function resourceInitialization_1($level) {
        $resourceLoadingLevelFactory = \org\allbinary\game\resource\ResourceLoadingLevelFactory::getInstance_0();
        if (($this->resourceAnimationChange_0() && ($level == $resourceLoadingLevelFactory->LOAD_EARLY->getLevel_0()))) {
            $this->clearResources_0();
            $this->resourceInitializationArray[$this->EARLY_CHANGABLE_RESOURCES]->init_0();
        }
        if (($this->resourceAnimationChange_0() && ($level == $resourceLoadingLevelFactory->LOAD_ALL->getLevel_0()))) {
            if ($this->allLoaded) {
                $this->clearResources_0();
            }
            if ((\org\allbinary\animation\FeaturedAnimationInterfaceFactoryInterfaceFactory::getInstance_0()->getList_0()->size_0() == 0)) {
                $this->resourceInitializationArray[$this->EARLY_CHANGABLE_RESOURCES]->init_0();
            }
            $this->resourceInitializationArray[$this->GAME_CHANGABLE_RESOURCES]->init_0();
            $this->allLoaded = true;
        }
    }
    public function resourceAnimationChange_0() {
        $changedGameFeatureListener = \org\allbinary\game\configuration\event\ChangedGameFeatureListener::getInstance_0();
        $gameConfigurationCentral = \org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0();
        if ($changedGameFeatureListener->isChangedGameConfiguration_1($gameConfigurationCentral->SCALE)) {
            return true;
        }
        if (\org\allbinary\game\configuration\event\ChangedGameFeatureListener::getInstance_0()->isChangedFeature_1(\org\allbinary\game\configuration\feature\MainFeatureFactory::getInstance_0()->STATIC)) {
            return true;
        }
        return false;
    }
    public function clearResources_0() {
        $this->allLoaded = false;
        \org\allbinary\image\GameFeatureImageCacheFactory::releaseAll_0();
        $featuredAnimationInterfaceFactoryInterfaceFactory = \org\allbinary\animation\FeaturedAnimationInterfaceFactoryInterfaceFactory::getInstance_0();
        $featuredAnimationInterfaceFactoryInterfaceFactory->clear_0();
        \org\allbinary\game\resource\FeaturedResourceRelativeRelationshipFactory::getInstance_0()->clear_0();
    }
    public function setGameInitialized_1($gameInitialized) {
        $this->gameInitialized = $gameInitialized;
    }
    public function isGameInitialized_0() {
        return $this->gameInitialized;
    }
    public function getPortion_0() {
        return $this->portion;
    }
    public function setInitialized_1($initialized) {
        $this->initialized = $initialized;
    }
    public function isInitialized_0() {
        return $this->initialized;
    }
}

\org\allbinary\game\init\BaseGameInitialization::jclinit();

