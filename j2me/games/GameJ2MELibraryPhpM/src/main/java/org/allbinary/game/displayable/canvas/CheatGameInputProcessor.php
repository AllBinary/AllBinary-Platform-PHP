<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class CheatGameInputProcessor extends \org\allbinary\game\input\PlayerGameInput {
    public $PROCESS_GAME = null;
    public $gameCanvas = null;
    public $gameKeyFactory = null;
    public static $jci_CheatGameInputProcessor = false;
    public static $inputProcessor = null;

    public static function jclinit() {
        if (self::$jci_CheatGameInputProcessor) {
            return;
        }
        self::$jci_CheatGameInputProcessor = true;
        self::$inputProcessor = \org\allbinary\game\layer\special\SpecialGameInputFactory::$NO_SPECIAL_GAME_INPUT;
    }

    public function initFields_CheatGameInputProcessor() {
        $this->PROCESS_GAME = 'processGame';
        $this->gameKeyFactory = \org\allbinary\game\input\GameKeyFactory::getInstance_0();
        return $this;
    }
    public function jinit_CheatGameInputProcessor_1($gameCanvas) {
        $this->jinit_PlayerGameInput_3((new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0(), (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0(), -1);
        $this->initFields_CheatGameInputProcessor();
        $this->gameCanvas = $gameCanvas;
        return $this;
    }
    public function update_0() {
        try {
            $gameLayerManager = $this->gameCanvas->getLayerManager_0();
            $list = $this->getGameKeyEventList_0();
            $size = $list->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $anyType = $list->objectArray[$index];
                $key = \org\allbinary\game\input\event\GameKeyEventUtil::getKey_1($anyType);
                if (($key == $this->gameKeyFactory->LEVEL_DOWN->getId_0())) {
                    self::$inputProcessor->strafeLeft_0();
                    break;
                } else if (($key == $this->gameKeyFactory->LEVEL_UP->getId_0())) {
                    self::$inputProcessor->strafeRight_0();
                    break;
                }
                if (($key == $this->gameKeyFactory->LEFT->getId_0())) {
                    self::$inputProcessor->left_0();
                    break;
                } else if (($key == $this->gameKeyFactory->RIGHT->getId_0())) {
                    self::$inputProcessor->right_0();
                    break;
                } else if (($key == $this->gameKeyFactory->UP->getId_0())) {
                    self::$inputProcessor->up_0();
                    break;
                } else if (($key == $this->gameKeyFactory->DOWN->getId_0())) {
                    self::$inputProcessor->down_0();
                    break;
                } else if (($key == $this->gameKeyFactory->KEY_NUM1->getId_0())) {
                    self::$inputProcessor->special1_2($gameLayerManager, \org\allbinary\game\input\event\GameKeyEvent::$NONE);
                    break;
                } else if (($key == $this->gameKeyFactory->KEY_NUM3->getId_0())) {
                    self::$inputProcessor->special2_2($gameLayerManager, \org\allbinary\game\input\event\GameKeyEvent::$NONE);
                    break;
                }
            }
            $list->clear_0();
        } catch (\Throwable $jxN82986) {
            $jcN82986 = \JR::caught($jxN82986);
            if (($jcN82986 instanceof \java\lang\Exception)) {
                $e = $jcN82986;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->UPDATE, $e);
            } else {
                throw $jxN82986;
            }
        }
    }
}

\org\allbinary\game\displayable\canvas\CheatGameInputProcessor::jclinit();

