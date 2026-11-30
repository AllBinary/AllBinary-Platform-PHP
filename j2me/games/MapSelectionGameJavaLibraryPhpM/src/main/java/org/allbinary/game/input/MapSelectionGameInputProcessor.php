<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class MapSelectionGameInputProcessor extends \org\allbinary\canvas\Processor implements \org\allbinary\game\input\GameInputProcessorInterface, \org\allbinary\game\input\PlayerGameInputCompositeInterface {
    public $logUtil = null;
    public $gameCanvas = null;
    public $raceTrackGeographicMapInterfaceFactoryInterface = null;
    public $preGameSelectorPaintable = null;
    public $inputTimeHelper = null;
    public $playerGameInput = null;
    public $lockedIndex = 0;
    public $abRunnable = null;
    public static $jci_MapSelectionGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_MapSelectionGameInputProcessor) {
            return;
        }
        self::$jci_MapSelectionGameInputProcessor = true;
    }

    public function initFields_MapSelectionGameInputProcessor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->inputTimeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(650);
        $this->abRunnable = (new \org\allbinary\game\input\MapSelectionGameInputProcessor_MapSelectionRunnable())->jinit_MapSelectionGameInputProcessor_MapSelectionRunnable_1($this);
        return $this;
    }
    public function jinit_MapSelectionGameInputProcessor_4($gameCanvas, $raceTrackGeographicMapInterfaceFactoryInterface, $mapSelectorPaintable, $lockedIndex) {
        $this->jinit_Processor_0();
        $this->initFields_MapSelectionGameInputProcessor();
        $this->gameCanvas = $gameCanvas;
        $this->raceTrackGeographicMapInterfaceFactoryInterface = $raceTrackGeographicMapInterfaceFactoryInterface;
        $this->preGameSelectorPaintable = $mapSelectorPaintable;
        $this->playerGameInput = (new \org\allbinary\game\input\GameInputProcessorComposite())->jinit_GameInputProcessorComposite_2('Map Selection', $this);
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
                    $this->preGameSelectorPaintable->getPreGameSelectionForm_0()->processInputKey_1($key);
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
            $list->clear_0();
        }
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

class MapSelectionGameInputProcessor_MapSelectionRunnable extends \org\allbinary\thread\ABRunnable {
    public $inputProcessor = null;
    public static $jci_MapSelectionGameInputProcessor_MapSelectionRunnable = false;

    public static function jclinit() {
        if (self::$jci_MapSelectionGameInputProcessor_MapSelectionRunnable) {
            return;
        }
        self::$jci_MapSelectionGameInputProcessor_MapSelectionRunnable = true;
    }

    public function initFields_MapSelectionGameInputProcessor_MapSelectionRunnable() {
        return $this;
    }
        public function jinit_MapSelectionGameInputProcessor_MapSelectionRunnable_1($inputProcessor) {
            $this->jinit_ABRunnable_0();
            $this->initFields_MapSelectionGameInputProcessor_MapSelectionRunnable();
            $this->inputProcessor = $inputProcessor;
            return $this;
        }
        public function run_0() {
            try {
                $this->setRunning_1(true);
                \org\allbinary\media\audio\SecondaryPlayerQueueFactory::getInstance_0()->add_1(\org\allbinary\media\audio\SelectSound::getInstance_0());
                $track = \JR::i32($this->inputProcessor->preGameSelectorPaintable->getPreGameSelectionForm_0()->getSelectedIndex_0() + 1);
                $wave = $this->inputProcessor->raceTrackGeographicMapInterfaceFactoryInterface->getFirstWaveWithTrack_1($track);
                $this->inputProcessor->gameCanvas->getLayerManager_0()->getGameInfo_0()->setCurrentLevel_1($wave);
                $this->inputProcessor->gameCanvas->buildGameInit_1(false);
                \org\allbinary\game\input\event\GameKeyEventHandler::getInstance_0()->removeListener_1($this->inputProcessor->getPlayerGameInput_0());
                $this->setRunning_1(false);
            } catch (\Throwable $jxN84904) {
                $jcN84904 = \JR::caught($jxN84904);
                if (($jcN84904 instanceof \java\lang\Exception)) {
                    $e = $jcN84904;
                $this->setRunning_1(false);
                $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
                } else {
                    throw $jxN84904;
                }
            }
        }
}

\org\allbinary\game\input\MapSelectionGameInputProcessor::jclinit();
\org\allbinary\game\input\MapSelectionGameInputProcessor_MapSelectionRunnable::jclinit();

