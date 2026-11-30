<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\init;

class GameInitializationUtil extends \java\lang\Object_ {
    public $EVENT = null;
    public static $jci_GameInitializationUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameInitializationUtil) {
            return;
        }
        self::$jci_GameInitializationUtil = true;
        self::$instance = (new \org\allbinary\game\init\GameInitializationUtil())->jinit_GameInitializationUtil_0();
    }

    public function initFields_GameInitializationUtil() {
        $this->EVENT = (new \org\allbinary\game\configuration\event\GameInitializedEvent())->jinit_GameInitializedEvent_1($this);
        return $this;
    }

    public function jinit_GameInitializationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_GameInitializationUtil();
        return $this;
    }
    public function initDemo_3($abeClientInformation, $canvas, $gameInitializationInterfaceFactoryInterface) {
        $mainFeatureFactory = \org\allbinary\game\configuration\feature\MainFeatureFactory::getInstance_0();
        if (\org\allbinary\game\configuration\event\ChangedGameFeatureListener::getInstance_0()->isChangedFeature_1($mainFeatureFactory->STATIC)) {
            $gameInitializationInterface = $gameInitializationInterfaceFactoryInterface->getInstance_0();
            $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
            if ($features->isFeature_1($mainFeatureFactory->LOAD_ALL)) {
                $this->initGame_3($abeClientInformation, $canvas, $gameInitializationInterfaceFactoryInterface);
            } else if ($features->isFeature_1($mainFeatureFactory->LOAD_ONDEMAND)) {
                $resourceLoadingLevelFactory = \org\allbinary\game\resource\ResourceLoadingLevelFactory::getInstance_0();
                $gameInitializationInterface->init_3($abeClientInformation, $canvas->getCustomCommandListener_0(), $resourceLoadingLevelFactory->LOAD_EARLY->getLevel_0());
                $this->EVENT->setResourceLoadingLevel_1($resourceLoadingLevelFactory->LOAD_EARLY);
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Loading Feature Available'));
            }
            \org\allbinary\game\configuration\event\GameInitializedEventHandler::getInstance_0()->fireEvent_1($this->EVENT);
        }
    }
    public function initGame_3($abeClientInformation, $canvas, $gameInitializationInterfaceFactoryInterface) {
        if (\org\allbinary\game\configuration\event\ChangedGameFeatureListener::getInstance_0()->isChangedFeature_1(\org\allbinary\game\configuration\feature\MainFeatureFactory::getInstance_0()->STATIC)) {
            $gameInitializationInterface = $gameInitializationInterfaceFactoryInterface->getInstance_0();
            $resourceLoadingLevelFactory = \org\allbinary\game\resource\ResourceLoadingLevelFactory::getInstance_0();
            $gameInitializationInterface->init_3($abeClientInformation, $canvas->getCustomCommandListener_0(), $resourceLoadingLevelFactory->LOAD_ALL->getLevel_0());
            $this->EVENT->setResourceLoadingLevel_1($resourceLoadingLevelFactory->LOAD_ALL);
            \org\allbinary\game\configuration\event\GameInitializedEventHandler::getInstance_0()->fireEvent_1($this->EVENT);
            \org\allbinary\game\configuration\event\ChangedGameFeatureListener::getInstance_0()->remove_1(\org\allbinary\game\configuration\feature\MainFeatureFactory::getInstance_0()->STATIC);
        }
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\init\GameInitializationUtil::jclinit();

