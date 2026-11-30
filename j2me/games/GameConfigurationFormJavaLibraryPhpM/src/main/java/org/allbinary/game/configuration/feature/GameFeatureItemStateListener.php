<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class GameFeatureItemStateListener extends \java\lang\Object_ implements \javax\microedition\lcdui\ItemStateListener {
    public $logUtil = null;
    public $gameOptionsForm = null;
    public static $jci_GameFeatureItemStateListener = false;
    public static $toggleList = null;

    public static function jclinit() {
        if (self::$jci_GameFeatureItemStateListener) {
            return;
        }
        self::$jci_GameFeatureItemStateListener = true;
        self::$toggleList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
    }

    public function initFields_GameFeatureItemStateListener() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GameFeatureItemStateListener_1($gameOptionsForm) {
        $this->jinit_Object_0();
        $this->initFields_GameFeatureItemStateListener();
        $this->gameOptionsForm = $gameOptionsForm;
        $gameFeatureFactory = \org\allbinary\game\configuration\feature\GameFeatureFactory::getInstance_0();
        \org\allbinary\game\configuration\feature\GameFeatureItemStateListener::add_1($gameFeatureFactory->ARTIFICIAL_INTELLEGENCE_PROCESSOR);
        \org\allbinary\game\configuration\feature\GameFeatureItemStateListener::add_1($gameFeatureFactory->COLLIDABLE_INTERFACE_LAYER_PROCESSOR);
        \org\allbinary\game\configuration\feature\GameFeatureItemStateListener::add_1($gameFeatureFactory->DAMAGE_FLOATERS);
        \org\allbinary\game\configuration\feature\GameFeatureItemStateListener::add_1($gameFeatureFactory->DROPPED_ITEMS);
        \org\allbinary\game\configuration\feature\GameFeatureItemStateListener::add_1($gameFeatureFactory->GAME_INPUT_LAYER_PROCESSOR);
        \org\allbinary\game\configuration\feature\GameFeatureItemStateListener::add_1($gameFeatureFactory->HEALTH_BARS);
        \org\allbinary\game\configuration\feature\GameFeatureItemStateListener::add_1($gameFeatureFactory->SOUND);
        \org\allbinary\game\configuration\feature\GameFeatureItemStateListener::add_1($gameFeatureFactory->TICKABLE_LAYER_PROCESSOR);
        return $this;
    }
    public static function add_1($gameFeature) {
        if ((!\JV::contains_1(self::$toggleList, $gameFeature))) {
            self::$toggleList->add_1($gameFeature);
        }
    }
    public function itemStateChanged_1($item) {
        try {
            $itemLabel = $item->getLabel_0();
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->ITEM_LABEL)->append_1($itemLabel)->toString_0(), $this, 'itemStateChanged');
            if (($item instanceof \org\allbinary\game\configuration\GameConfigurationGauge)) {
                \org\allbinary\game\configuration\GameConfigurationUtil::getInstance_0()->change_2($this->gameOptionsForm, $item);
            } else if (($item instanceof \javax\microedition\lcdui\ChoiceGroup)) {
                $gameFeatureUtil = \org\allbinary\game\configuration\feature\GameFeatureUtil::getInstance_0();
                if ($gameFeatureUtil->isExclusive_1($itemLabel)) {
                    $gameFeatureUtil->updateExclusiveForChoiceGroup_1($item);
                } else {
                    $gameFeatureUtil->updateMultiple_1($item);
                }
            }
        } catch (\Throwable $jxN79909) {
            $jcN79909 = \JR::caught($jxN79909);
            if (($jcN79909 instanceof \java\lang\Exception)) {
                $e = $jcN79909;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'itemStateChanged', $e);
            } else {
                throw $jxN79909;
            }
        }
    }
}

\org\allbinary\game\configuration\feature\GameFeatureItemStateListener::jclinit();

