<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\combat\canvas;

class CombatGameCanvas extends \org\allbinary\game\displayable\canvas\AllBinaryGameCanvas {
    public static $jci_CombatGameCanvas = false;
    public static $basicLayerProcessor = null;

    public static function jclinit() {
        if (self::$jci_CombatGameCanvas) {
            return;
        }
        self::$jci_CombatGameCanvas = true;
        self::$basicLayerProcessor = \JR::newArray(0, null);
    }

    public function initFields_CombatGameCanvas() {
        return $this;
    }
    public function jinit_CombatGameCanvas_5($cmdListener, $gameLayerManager, $highScoresFactoryInterface, $gameInitializationInterfaceFactoryInterface, $buffered) {
        $this->jinit_AllBinaryGameCanvas_5($cmdListener, $gameLayerManager, $highScoresFactoryInterface, $gameInitializationInterfaceFactoryInterface, $buffered);
        $this->initFields_CombatGameCanvas();
        return $this;
    }
    public function CombatGameCanvas_init_0() {
        \org\allbinary\game\combat\destroy\event\DestroyEventCircularStaticPool::getInstance_0()->init_1($this);
        \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0()->addNormalPortion_2(50, 'Destroy Events');
    }
    public function initApp_1($abeClientInformation) {
        $this->CombatGameCanvas_init_0();
        parent::initApp_1($abeClientInformation);
    }
    public function initConfigurablePortion_1($portion) {
        \org\allbinary\game\combat\destroy\DestroyedLayerProcessor::init_0();
        \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0()->addNormalPortion_2($portion, 'Basic Processors');
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $gameFeatureFactory = \org\allbinary\game\configuration\feature\GameFeatureFactory::getInstance_0();
        if (($features->isFeature_1($gameFeatureFactory->DROPPED_ITEMS) && $features->isFeature_1($gameFeatureFactory->DROPPED_ITEMS_FROM_DEATH))) {
            self::$basicLayerProcessor = \JR::newArray(2, null);
            self::$basicLayerProcessor[0] = \org\allbinary\game\combat\destroy\DestroyedLayerProcessor::getInstance_0();
            self::$basicLayerProcessor[1] = \org\allbinary\game\layer\drop\DropLayerProcessor::getInstance_0();
        } else {
            self::$basicLayerProcessor = \JR::newArray(1, null);
            self::$basicLayerProcessor[0] = \org\allbinary\game\combat\destroy\DestroyedLayerProcessor::getInstance_0();
        }
    }
    public function processPlayingGame_0() {
        parent::processPlayingGame_0();
        $index = \count(self::$basicLayerProcessor);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            self::$basicLayerProcessor[$index]->process_1($this->gameLayerManager);
        }
    }
    public function cleanupGame_0() {
        parent::cleanupGame_0();
        $index = \count(self::$basicLayerProcessor);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            self::$basicLayerProcessor[$index]->getList_0()->clear_0();
        }
        \org\allbinary\game\layer\identification\GroupLayerManagerListener::getInstance_0()->clear_0();
        \org\allbinary\game\layer\identification\GroupLayerManagerListener::getInstance_0()->log_0();
        \org\allbinary\game\combat\destroy\event\DestroyedEventHandler::getInstance_0()->removeAllListeners_0();
        $this->cleanupManager_0();
    }
    public function cleanupManager_0() {
        $this->gameLayerManager->cleanup_0();
    }
}

\org\allbinary\game\combat\canvas\CombatGameCanvas::jclinit();

