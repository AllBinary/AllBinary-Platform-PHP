<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class AllBinaryGameLayerManager extends \org\allbinary\layer\AllBinaryLayerManager {
    public $backgroundBasicColor = null;
    public $foregroundBasicColor = null;
    public $gameInfo = null;
    public $playerGameInputCompositeInterface = null;
    public static $jci_AllBinaryGameLayerManager = false;
    public static $NULL_ALLBINARY_LAYER_MANAGER = null;
    public static $ID = null;

    public static function jclinit() {
        if (self::$jci_AllBinaryGameLayerManager) {
            return;
        }
        self::$jci_AllBinaryGameLayerManager = true;
        self::$NULL_ALLBINARY_LAYER_MANAGER = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
        self::$ID = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(22);
    }

    public function initFields_AllBinaryGameLayerManager() {
        $this->playerGameInputCompositeInterface = \org\allbinary\game\input\NullPlayerGameInputComposite::$NULL_PLAYER_GAME_INPUT_COMPOSITE;
        return $this;
    }
    public static function getNullInstance_0() {
        if ((\JR::same(self::$NULL_ALLBINARY_LAYER_MANAGER, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$NULL_ALLBINARY_LAYER_MANAGER = (new \org\allbinary\game\layer\AllBinaryGameLayerManager())->jinit_AllBinaryGameLayerManager_3(\org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLACK, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE, \org\allbinary\game\GameInfo::$NONE);
        }
        return self::$NULL_ALLBINARY_LAYER_MANAGER;
    }
    public function jinit_AllBinaryGameLayerManager_3($backgroundBasicColor, $foregroundBasicColor, $gameInfo) {
        $this->jinit_AllBinaryLayerManager_0();
        $this->initFields_AllBinaryGameLayerManager();
        $this->backgroundBasicColor = $backgroundBasicColor;
        $this->foregroundBasicColor = $foregroundBasicColor;
        $itemColorFactory = \org\allbinary\graphics\ItemColorFactory::getInstance_0();
        $itemColorFactory->INVERT_PAINT = $this->backgroundBasicColor->intValue_0();
        $itemColorFactory->PAINT = $this->foregroundBasicColor->intValue_0();
        $this->gameInfo = $gameInfo;
        return $this;
    }
    public function getLayerManager_0() {
        return $this;
    }
    public function init_0() {
    }
    public function getBackgroundBasicColor_0() {
        return $this->backgroundBasicColor;
    }
    public function setBackgroundBasicColor_1($backgroundBasicColor) {
        $this->backgroundBasicColor = $backgroundBasicColor;
        \org\allbinary\graphics\ItemColorFactory::getInstance_0()->INVERT_PAINT = $this->backgroundBasicColor->intValue_0();
    }
    public function getForegroundBasicColor_0() {
        return $this->foregroundBasicColor;
    }
    public function setForegroundBasicColor_1($foregroundBasicColor) {
        $this->foregroundBasicColor = $foregroundBasicColor;
        \org\allbinary\graphics\ItemColorFactory::getInstance_0()->PAINT = $this->foregroundBasicColor->intValue_0();
    }
    public function getGameInfo_0() {
        return $this->gameInfo;
    }
    public function setGameInfo_1($gameInfo) {
        $this->gameInfo = $gameInfo;
    }
    public function setLayerProcessorList_1($list) {
        $layerProcessorInterfaceArray = \JR::newArray($list->size_0(), null);
        $size = \count($layerProcessorInterfaceArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $layerProcessorInterfaceArray[$index] = $list->objectArray[$index];
        }
        $this->setLayerProcessorArray_1($layerProcessorInterfaceArray);
    }
    public function setPlayerGameInputCompositeInterface_1($playerGameInputCompositeInterface) {
        $this->playerGameInputCompositeInterface = $playerGameInputCompositeInterface;
    }
    public function getPlayerGameInputCompositeInterface_0() {
        return $this->playerGameInputCompositeInterface;
    }
}

\org\allbinary\game\layer\AllBinaryGameLayerManager::jclinit();

