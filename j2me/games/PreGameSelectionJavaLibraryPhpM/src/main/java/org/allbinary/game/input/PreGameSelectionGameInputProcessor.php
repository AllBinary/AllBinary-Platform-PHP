<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class PreGameSelectionGameInputProcessor extends \org\allbinary\canvas\Processor implements \org\allbinary\game\input\GameInputProcessorInterface, \org\allbinary\game\input\PlayerGameInputCompositeInterface {
    public $logUtil = null;
    public $gameCanvas = null;
    public $preGameSelectorPaintable = null;
    public $inputTimeHelper = null;
    public $nextGameState = null;
    public $playerGameInput = null;
    public $lockedIndex = 0;
    public $abRunnable = null;
    public static $jci_PreGameSelectionGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_PreGameSelectionGameInputProcessor) {
            return;
        }
        self::$jci_PreGameSelectionGameInputProcessor = true;
    }

    public function initFields_PreGameSelectionGameInputProcessor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->inputTimeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(650);
        $this->abRunnable = (new \org\allbinary\game\input\PreGameSelectionGameInputProcessor_PreGameSelectionRunnable())->jinit_PreGameSelectionGameInputProcessor_PreGameSelectionRunnable_1($this, $this);
        return $this;
    }
    public function jinit_PreGameSelectionGameInputProcessor_4($gameCanvas, $preGameSelectorPaintable, $nextGameState, $lockedIndex) {
        $this->jinit_Processor_0();
        $this->initFields_PreGameSelectionGameInputProcessor();
        $this->gameCanvas = $gameCanvas;
        $this->preGameSelectorPaintable = $preGameSelectorPaintable;
        $this->nextGameState = $nextGameState;
        $this->playerGameInput = (new \org\allbinary\game\input\GameInputProcessorComposite())->jinit_GameInputProcessorComposite_2('Pre Game Selection', $this);
        $this->lockedIndex = $lockedIndex;
        return $this;
    }
    public function process_0() {
        $this->getPlayerGameInput_0()->update_0();
    }
    public function onInput_1($list) {
        $size = $list->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $anyType = $list->get_1($index);
            $key = \org\allbinary\game\input\event\GameKeyEventUtil::getKey_1($anyType);
            if ((((($key == \javax\microedition\lcdui\Canvas::$LEFT) || ($key == \javax\microedition\lcdui\Canvas::$RIGHT)) || ($key == \javax\microedition\lcdui\Canvas::$UP)) || ($key == \javax\microedition\lcdui\Canvas::$DOWN))) {
                if ($this->inputTimeHelper->isTimeTNT_0()) {
                    \org\allbinary\media\audio\SecondaryPlayerQueueFactory::getInstance_0()->add_1(\org\allbinary\media\audio\SelectSound::getInstance_0());
                    $this->getPreGameSelectorPaintable_0()->getPreGameSelectionForm_0()->processInputKey_1($key);
                    break;
                }
            } else if (($key == \javax\microedition\lcdui\Canvas::$KEY_NUM0)) {
                $selectedIndex = $this->preGameSelectorPaintable->getPreGameSelectionForm_0()->getSelectedIndex_0();
                if ((($selectedIndex < $this->lockedIndex) || (!\org\allbinary\logic\system\security\licensing\LockedUtil::getInstance_0()->isLocked_0()))) {
                    if ((!$this->abRunnable->isRunning_0())) {
                        $this->abRunnable->setRunning_1(true);
                        \org\allbinary\thread\ThreadObjectUtil::getInstance_0()->processThread_1($this->abRunnable);
                    }
                    break;
                } else {
                    \org\allbinary\logic\system\security\licensing\LockedFeatureNotificationUtil::getInstance_0()->fire_0();
                }
            }
        }
        $list->clear_0();
    }
    public function getPreGameSelectorPaintable_0() {
        return $this->preGameSelectorPaintable;
    }
    public function processInput_1($layerManager) {
    }
    public function initInputProcessors_0() {
    }
    public function getName_0() {
        return $this->toString_0();
    }
    public function getPlayerGameInput_0() {
        return $this->playerGameInput;
    }
}

class PreGameSelectionGameInputProcessor_PreGameSelectionRunnable extends \org\allbinary\thread\ABRunnable {
    public $jouter = null;
    public $inputProcessor = null;
    public static $jci_PreGameSelectionGameInputProcessor_PreGameSelectionRunnable = false;

    public static function jclinit() {
        if (self::$jci_PreGameSelectionGameInputProcessor_PreGameSelectionRunnable) {
            return;
        }
        self::$jci_PreGameSelectionGameInputProcessor_PreGameSelectionRunnable = true;
    }

    public function initFields_PreGameSelectionGameInputProcessor_PreGameSelectionRunnable() {
        return $this;
    }
        public function jinit_PreGameSelectionGameInputProcessor_PreGameSelectionRunnable_1($jouter, $inputProcessor) {
            $this->jouter = $jouter;
            $this->jinit_ABRunnable_0();
            $this->initFields_PreGameSelectionGameInputProcessor_PreGameSelectionRunnable();
            $this->inputProcessor = $inputProcessor;
            return $this;
        }
        public function run_0() {
            try {
                $this->setRunning_1(true);
                \org\allbinary\media\audio\SecondaryPlayerQueueFactory::getInstance_0()->add_1(\org\allbinary\media\audio\SelectSound::getInstance_0());
                $this->inputProcessor->gameCanvas->setGameState_1($this->inputProcessor->nextGameState);
                \org\allbinary\game\input\event\GameKeyEventHandler::getInstance_0()->removeListener_1($this->inputProcessor->getPlayerGameInput_0());
                $this->setRunning_1(false);
            } catch (\Throwable $jxN84499) {
                $jcN84499 = \JR::caught($jxN84499);
                if (($jcN84499 instanceof \java\lang\Exception)) {
                    $e = $jcN84499;
                $this->setRunning_1(false);
                $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
                } else {
                    throw $jxN84499;
                }
            }
        }
}

\org\allbinary\game\input\PreGameSelectionGameInputProcessor::jclinit();
\org\allbinary\game\input\PreGameSelectionGameInputProcessor_PreGameSelectionRunnable::jclinit();

