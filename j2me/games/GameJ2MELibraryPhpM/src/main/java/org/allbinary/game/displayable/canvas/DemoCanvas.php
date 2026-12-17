<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class DemoCanvas extends \org\allbinary\canvas\RunnableCanvas implements \org\allbinary\game\displayable\canvas\GameCanvasRunnableInterface, \org\allbinary\game\displayable\canvas\MenuListener, \org\allbinary\graphics\displayable\event\DisplayChangeEventListener, \org\allbinary\game\displayable\canvas\DemoPaintableInterface {
    public $basicColorFactory = null;
    public $myCommandsFactory = null;
    public $gameAdStateFactory = null;
    public $gameInputStrings = null;
    public $gameStateFactory = null;
    public $threadFactoryUtil = null;
    public $formUtil = null;
    public $fullscreenPaintable = null;
    public $basicGameDemoPaintable = null;
    public $specialAnimationInterface = null;
    public $paintedSpecialAnimationInterface = null;
    public $fullScreenUtil = null;
    public $gameCanvas = null;
    public $highScoresHelper = null;
    public $realHighScoresPaintable = null;
    public $highScoresPaintable = null;
    public $state = 0;
    public $canvasThread = null;
    public $timeDelayHelper = null;
    public $basicColor = null;
    public $abeClientInformation = null;
    public $highScoresFactoryInterface = null;
    public $menuInputProcessor = null;
    public $menuForm = null;
    public $gameInitializationInterfaceFactoryInterface = null;
    public $initialized = false;
    public $demoGameRunnable = null;
    public $defaultPaintableInterface = null;
    public $paintableInterface = null;
    public $overlayPaintable = null;
    public $progressPaintable = null;
    public $tempWait = 0;
    public $inputToGameKeyMapping = null;
    public $gameRunnable = null;
    public $isSingleKeyRepeatableProcessing = false;
    public $NONE = null;
    public $gameKeyEventFactory = null;
    public $lastKeyNotMapped = 0;
    public $SET_STATE = null;
    public $baseGameStatistics = null;
    public static $jci_DemoCanvas = false;
    public static $id = 0;
    public static $BOT_GAME_STATS = 'Bot Game Statistics: ';
    public static $TYPE = 3;

    public static function jclinit() {
        if (self::$jci_DemoCanvas) {
            return;
        }
        self::$jci_DemoCanvas = true;
    }

    public function initFields_DemoCanvas() {
        $this->basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        $this->myCommandsFactory = \org\allbinary\graphics\displayable\command\MyCommandsFactory::getInstance_0();
        $this->gameAdStateFactory = \org\allbinary\business\advertisement\GameAdStateFactory::getInstance_0();
        $this->gameInputStrings = \org\allbinary\game\input\GameInputStrings::getInstance_0();
        $this->gameStateFactory = \org\allbinary\game\state\GameStateFactory::getInstance_0();
        $this->threadFactoryUtil = \org\allbinary\thread\ThreadFactoryUtil::getInstance_0();
        $this->formUtil = \org\allbinary\game\displayable\canvas\FormUtil::getInstance_0();
        $this->fullscreenPaintable = \org\allbinary\graphics\displayable\screen\FullScreenPaintableFactory::getInstance_0()->paintable;
        $this->basicGameDemoPaintable = \org\allbinary\graphics\paint\StatePaintableFactory::getInstance_0();
        $this->specialAnimationInterface = \org\allbinary\animation\special\SpecialAnimation::getInstance_0();
        $this->paintedSpecialAnimationInterface = \org\allbinary\animation\special\SpecialAnimation::getInstance_0();
        $this->fullScreenUtil = \org\allbinary\canvas\FullScreenUtil::getInstance_0();
        $this->gameCanvas = \org\allbinary\game\displayable\canvas\NullGameCanvas::getInstance_0();
        $this->highScoresHelper = (new \org\allbinary\game\score\HighScoresHelper())->jinit_HighScoresHelper_0();
        $this->realHighScoresPaintable = (new \org\allbinary\game\score\HighScoresPaintable())->jinit_HighScoresPaintable_0();
        $this->highScoresPaintable = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
        $this->state = 0;
        $this->canvasThread = \org\allbinary\thread\NullThread::$NULL_THREAD;
        $this->timeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(6000);
        $this->basicColor = $this->basicColorFactory->RED;
        $this->menuInputProcessor = \org\allbinary\game\displayable\canvas\NoMenuInputProcessor::getInstance_0();
        $this->menuForm = \org\allbinary\graphics\form\ScrollSelectionForm::getNullScrollSelectionForm_0();
        $this->defaultPaintableInterface = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
        $this->paintableInterface = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
        $this->progressPaintable = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getLazyInstance_0();
        $this->tempWait = \org\allbinary\game\displayable\canvas\NullWaitGameRunnable::getInstance_0()->WAIT;
        $this->inputToGameKeyMapping = \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->getInputMapping_0();
        $this->gameRunnable = \org\allbinary\game\displayable\canvas\NullWaitGameRunnable::getInstance_0();
        $this->isSingleKeyRepeatableProcessing = \org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\InputFeatureFactory::getInstance_0()->SINGLE_KEY_REPEAT_PRESS);
        $this->NONE = \org\allbinary\game\input\GameKeyFactory::getInstance_0()->NONE;
        $this->gameKeyEventFactory = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0();
        $this->lastKeyNotMapped = -1;
        $this->SET_STATE = 'setState';
        $this->baseGameStatistics = \org\allbinary\canvas\GameStatisticsFactory::getInstance_0();
        return $this;
    }
    public function jinit_DemoCanvas_7($abeClientInformation, $commandListener, $highScoresFactoryInterface, $paintable, $overlayPaintable, $gameInitializationInterfaceFactoryInterface, $isContinue) {
        $this->jinit_RunnableCanvas_3($commandListener, \org\allbinary\graphics\opengles\CurrentDisplayableFactory::getInstance_0()->DEFAULT_CHILD_NAME_LIST, true);
        $this->initFields_DemoCanvas();
        $this->abeClientInformation = $abeClientInformation;
        $this->setWait_1(\org\allbinary\game\displayable\canvas\NullWaitGameRunnable::getInstance_0()->WAIT);
        $this->gameInitializationInterfaceFactoryInterface = $gameInitializationInterfaceFactoryInterface;
        \org\allbinary\game\init\GameInitializationUtil::getInstance_0()->initDemo_3($abeClientInformation, $this, $gameInitializationInterfaceFactoryInterface);
        \org\allbinary\graphics\ResizableListenerHandler::getInstance_0()->fireEvent_1(false);
        $this->overlayPaintable = $overlayPaintable;
        $this->highScoresFactoryInterface = $highScoresFactoryInterface;
        $this->setDefaultPaintableInterface_1($paintable);
        $this->setPaintableInterface_1($this->getDefaultPaintableInterface_0());
        if ($isContinue) {
            $this->addCommand_1(\org\allbinary\game\commands\GameCommandsFactory::getInstance_0()->CONTINUE_COMMAND);
        }
        if (\org\allbinary\game\configuration\event\ChangedGameFeatureListener::getInstance_0()->isChangedFeature_1(\org\allbinary\game\configuration\feature\GameFeatureFactory::getInstance_0()->SOUND)) {
            $this->mediaInit_0();
        }
        $this->demoGameRunnable = (new \org\allbinary\game\displayable\canvas\DemoGameStartupRunnable())->jinit_DemoGameStartupRunnable_1($this);
        \org\allbinary\graphics\displayable\event\DisplayChangeEventHandler::getInstance_0()->addListenerInterface_1($this);
        return $this;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onDisplayChangeEvent_1($displayChangeEvent) {
        try {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonLabels->START_LABEL)->append_1(\JV::toString_0($this->displayInfo))->toString_0(), $this, $this->canvasStrings->ON_DISPLAY_CHANGE_EVENT);
            $scrollSelectionForm = $this->getMenuForm_0();
            if (($scrollSelectionForm !== null)) {
                $formType = \org\allbinary\graphics\form\FormTypeFactory::getInstance_0()->getFormType_0();
                $rectangle = $this->formUtil->createFormRectangle_0();
                $scrollSelectionForm->init_2($rectangle, $formType);
            }
            $this->overlayPaintable->init_0();
        } catch (\Throwable $jxN104709) {
            $jcN104709 = \JR::caught($jxN104709);
            if (($jcN104709 instanceof \java\lang\Exception)) {
                $e = $jcN104709;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->canvasStrings->ON_DISPLAY_CHANGE_EVENT, $e);
            } else {
                throw $jxN104709;
            }
        }
    }
    public function getCustomCommands_0() {
        $gameCommandsFactory = \org\allbinary\game\commands\GameCommandsFactory::getInstance_0();
        if (\org\allbinary\J2MEUtil::isHTML_0()) {
            $commandArray = \JR::arr([$gameCommandsFactory->START_COMMAND, \org\allbinary\game\score\HighScoreCommands::getInstance_0()->DISPLAY, \org\allbinary\game\displayable\canvas\GameInputMappingCanvas::$DISPLAY, $gameCommandsFactory->DISPLAY_ABOUT]);
            return $commandArray;
        } else {
            $commandList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $commandList->add_1($gameCommandsFactory->START_COMMAND);
            $inApplicationPurchaseFactory = \org\allbinary\logic\system\security\licensing\InApplicationPurchaseFactory::getInstance_0();
            if ($inApplicationPurchaseFactory->isEnabled_0()) {
                $list = \org\allbinary\logic\system\security\licensing\LockableFeatureFactory::getInstance_0()->getList_0();
                if ((($list->size_0() > 0) && (!$inApplicationPurchaseFactory->isPurchased_1($list->get_1(0))))) {
                    $commandList->add_1($gameCommandsFactory->BUY_COMMAND);
                }
            }
            $commandList->add_1(\org\allbinary\game\score\HighScoreCommands::getInstance_0()->DISPLAY);
            try {
                $isOverScan = \org\allbinary\logic\system\os\OperatingSystemFactory::getInstance_0()->getOperatingSystemInstance_0()->isOverScan_0();
                if (\org\allbinary\game\layer\SWTUtil::$isSWT) {
                    $commandList->add_1(\org\allbinary\game\displayable\canvas\GameInputMappingCanvas::$DISPLAY);
                } else if ((!$isOverScan)) {
                    $commandList->add_1($gameCommandsFactory->DISPLAY_OPTIONS);
                    $commandList->add_1($gameCommandsFactory->DISPLAY_LOAD_FORM);
                    $commandList->add_1(\org\allbinary\game\displayable\canvas\GameInputMappingCanvas::$DISPLAY);
                }
            } catch (\Throwable $jxN105740) {
                $jcN105740 = \JR::caught($jxN105740);
                if (($jcN105740 instanceof \java\lang\Exception)) {
                    $e = $jcN105740;
                } else {
                    throw $jxN105740;
                }
            }
            $commandList->add_1($gameCommandsFactory->DISPLAY_ABOUT);
            $commandArray = $commandList->toArray_0();
            return $commandArray;
        }
    }
    public function initCommands_1($cmdListener) {
        $this->removeAllCommands_0();
        $commandArray = $this->getCustomCommands_0();
        $size = \count($commandArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->addCommand_1($commandArray[$index]);
        }
        \org\allbinary\canvas\CustomGameMenuUtil::add_1($this);
        $this->setCommandListener_1($cmdListener);
    }
    public function initPostPaint_0() {
    }
    public function mediaInit_0() {
        \org\allbinary\media\audio\AllBinaryMediaManager::init_1(\org\allbinary\media\audio\EarlySoundsFactory::getInstance_0());
    }
    public function itemStateChanged_1($item) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2($this->commonStrings->NOT_IMPLEMENTED, $this);
    }
    public function initMenu_0() {
        $this->close_0();
        $commandTextItemArrayFactory = \org\allbinary\game\displayable\canvas\DemoLimitedCommandTextItemArrayFactory::getInstance_0()->getCommandTextItemArrayFactory_0();
        $items = $commandTextItemArrayFactory->getInstance_3($this->getCommandStack_0(), $this->basicColorFactory->BLACK, $this->basicColorFactory->WHITE);
        $formType = \org\allbinary\graphics\form\FormTypeFactory::getInstance_0()->getFormType_0();
        $rectangle = $this->formUtil->createFormRectangle_0();
        \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonLabels->START_LABEL)->append_1(\JV::toString_0($this->displayInfo))->toString_0(), $this, 'initMenu');
        $scrollSelectionForm = \org\allbinary\graphics\form\CommandCurrentSelectionFormFactory::getInstance_8(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, $items, $rectangle, $formType, 15, true, $this->basicColorFactory->BLACK, $this->basicColorFactory->WHITE);
        $this->setMenuForm_1($scrollSelectionForm);
        $formType2 = \org\allbinary\graphics\form\FormTypeFactory::getInstance_0()->getFormType_0();
        $rectangle2 = $this->formUtil->createFormRectangle_0();
        $scrollSelectionForm->init_2($rectangle2, $formType2);
        if ((!\JR::same($this->getMenuForm_0(), \org\allbinary\graphics\form\ScrollSelectionFormNoneFactory::getInstance_0()))) {
            $this->setMenuInputProcessor_1((new \org\allbinary\game\displayable\canvas\CommandFormInputProcessor())->jinit_CommandFormInputProcessor_4((new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0(), -1, $this, $this->getMenuForm_0()));
        }
        $this->open_0();
    }
    public function open_0() {
        \org\allbinary\input\motion\gesture\observer\BasicMotionGesturesHandler::getInstance_0()->addListenerInterface_1($this->getMenuInputProcessor_0());
        \org\allbinary\game\input\event\GameKeyEventHandler::getInstance_0()->addListener_1($this->getMenuInputProcessor_0());
    }
    public function close_0() {
        \org\allbinary\input\motion\gesture\observer\BasicMotionGesturesHandler::getInstance_0()->removeListener_1($this->getMenuInputProcessor_0());
        \org\allbinary\game\input\event\GameKeyEventHandler::getInstance_0()->removeListener_1($this->getMenuInputProcessor_0());
    }
    public function getSourceId_0() {
        return self::$id;
    }
    public function keyPressed_1($keyCode) {
        $this->keyPressedByDevice_2($keyCode, 0);
    }
    public function keyReleased_1($keyCode) {
        $this->keyReleasedByDevice_2($keyCode, 0);
    }
    public function keyRepeated_1($keyCode) {
        $this->keyRepeatedByDevice_2($keyCode, 0);
    }
    public function keyPressedByDevice_2($keyCode, $deviceId) {
        $this->addGameKeyEvent_2($keyCode, false);
    }
    public function keyReleasedByDevice_2($keyCode, $deviceId) {
        $this->removeGameKeyEvent_2($keyCode, false);
    }
    public function keyRepeatedByDevice_2($keyCode, $deviceId) {
        if ($this->isSingleKeyRepeatableProcessing) {
            $this->addGameKeyEvent_2($keyCode, true);
        }
    }
    public function addGameKeyEvent_2($keyCode, $repeated) {
        try {
            $gameKey = $this->inputToGameKeyMapping->getInstanceForCanvas_2($this, $keyCode);
            if (($gameKey !== $this->NONE)) {
                $gameKeyEvent = $this->gameKeyEventFactory->getInstanceForInput_2($this, $gameKey);
                \org\allbinary\game\input\event\DownGameKeyEventHandler::getInstance_0()->fireEvent_1($gameKeyEvent);
            } else {
                if (($this->lastKeyNotMapped != $keyCode)) {
                    $this->lastKeyNotMapped = $keyCode;
                    $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->gameInputStrings->NO_KEY)->appendint_1($keyCode)->toString_0(), $this, $this->gameInputStrings->ADD_KEY_EVENT);
                }
            }
        } catch (\Throwable $jxN108927) {
            $jcN108927 = \JR::caught($jxN108927);
            if (($jcN108927 instanceof \java\lang\Exception)) {
                $e = $jcN108927;
            $this->logUtil->put_4('Key Event Error', $this, $this->gameInputStrings->ADD_KEY_EVENT, $e);
            } else {
                throw $jxN108927;
            }
        }
    }
    public function removeGameKeyEvent_2($keyCode, $repeated) {
        try {
            $gameKey = $this->inputToGameKeyMapping->getInstanceForCanvas_2($this, $keyCode);
            if (($gameKey !== $this->NONE)) {
                $gameKeyEvent = $this->gameKeyEventFactory->getInstanceForInput_2($this, $gameKey);
                \org\allbinary\game\input\event\UpGameKeyEventHandler::getInstance_0()->fireEvent_1($gameKeyEvent);
            } else {
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->gameInputStrings->NO_KEY)->appendint_1($keyCode)->toString_0(), $this, $this->gameInputStrings->REMOVE_KEY_EVENT);
            }
        } catch (\Throwable $jxN109477) {
            $jcN109477 = \JR::caught($jxN109477);
            if (($jcN109477 instanceof \java\lang\Exception)) {
                $e = $jcN109477;
            $this->logUtil->put_4('Key Event Error', $this, $this->gameInputStrings->REMOVE_KEY_EVENT, $e);
            } else {
                throw $jxN109477;
            }
        }
    }
    public function pause_0() {
        $this->close_0();
        $this->setPaused_1(true);
        $this->gameRunnable = \org\allbinary\game\displayable\canvas\NullWaitGameRunnable::getInstance_0();
        $this->gameCanvas->pause_0();
    }
    public function unPause_0() {
        $this->open_0();
        $this->gameCanvas->unPause_0();
        $this->gameRunnable = $this->gameCanvas->gameRunnable;
        $this->setPaused_1(false);
    }
    public function isPausable_0() {
        if ((\JR::same(\org\allbinary\graphics\opengles\CurrentDisplayableFactory::getInstance_0()->getUsedRunnable_0(), \org\allbinary\game\displayable\canvas\NullWaitGameRunnable::getInstance_0()))) {
            return true;
        } else {
            return false;
        }
    }
    public function isGameOver_0() {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonStrings->NOT_IMPLEMENTED)->append_1(' since not a game')->toString_0(), $this, 'isGameOver');
        return false;
    }
    public function setLoadStateHashtable_1($hashtable) {
        $this->logUtil->putF_3('Trying to continue a demo lol - only continue a game canvas not the demo', $this, 'setLoadStateHashtable');
    }
    public function getLoadStateHashtable_0() {
        $this->logUtil->putF_3('Trying to continue a demo lol - only continue a game canvas not the demo', $this, 'getLoadStateHashtable');
        return $this->stdUtil->NULL_TABLE;
    }
    public function getCurrentStateHashtable_0() {
        $this->logUtil->putF_3('Trying to save the AI lol', $this, 'getCurrentStateHashtable');
        return $this->stdUtil->NULL_TABLE;
    }
    public function setHighScoreSubmitted_1($isNotUsed) {
    }
    public function paint_1($graphics) {
        $this->paintableInterface->paint_1($graphics);
        $this->paintedSpecialAnimationInterface->paintXY_3($graphics, 0, 0);
        $this->highScoresPaintable->paint_1($graphics);
        $this->getBasicGameDemoPaintable_0()->paint_1($graphics);
        $this->overlayPaintable->paint_1($graphics);
        $this->fullscreenPaintable->paint_1($graphics);
        $this->progressPaintable->paint_1($graphics);
    }
    public function paintThreed_1($graphics) {
        $this->paintableInterface->paintThreed_1($graphics);
        $this->paintedSpecialAnimationInterface->paintThreedXYZ_4($graphics, 0, 0, 0);
    }
    public function processGameOver_0() {
        $this->logUtil->putF_3('Not Implemented since not a game', $this, 'setGameOver');
    }
    public function demoStateChange_0() {
        $newState = \JR::i32($this->state + 1);
        if (($newState > 2)) {
            $newState = 0;
        } else if (($newState == 2)) {
            if ((!$this->highScoresHelper->isAnyHighScores_0())) {
                $newState = 0;
            } else {
                $highScores = $this->highScoresHelper->getNextHighScores_0();
                if ((\JR::same($highScores, \org\allbinary\game\score\NullHighScoresSingletonFactory::getInstance_0()))) {
                    $newState = 0;
                } else {
                    $this->getRealHighScoresPaintable_0()->setHighScores_1($highScores);
                }
            }
        }
        $this->setState_1($newState);
        $this->updateDemoState_0();
    }
    public function updateDemoState_0() {
        \org\allbinary\logic\communication\log\PreLogUtil::put_3(\JV::toString_0(\org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->createInstance_1($this->state)), $this, $this->SET_STATE);
        $this->getBasicGameDemoPaintable_0()->setState_1($this->state);
        if (($this->state == 0)) {
            $this->highScoresPaintable = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
            $this->paintedSpecialAnimationInterface = $this->getSpecialAnimationInterface_0();
            if (((!$this->demoGameRunnable->isRunning_0()) && $this->gameCanvas->isInitialized_0())) {
                $this->getSpecialAnimationInterface_0()->reset_0();
            }
        } else if (($this->state == 1)) {
            $this->paintedSpecialAnimationInterface = \org\allbinary\animation\special\SpecialAnimation::getInstance_0();
        } else if (($this->state == 2)) {
            $this->highScoresPaintable = $this->getRealHighScoresPaintable_0();
        }
        $gameAdState = $this->gameAdStateFactory->getCurrentInstance_0();
        $gameAdState->processPageAdState_0();
    }
    public function getNextRandom_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function createGameLayerManager_1($randomValue) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function createRunnable_1($randomLevel) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function create_0() {
        \org\allbinary\logic\communication\log\PreLogUtil::put_3($this->commonStrings->START, $this, 'create');
        $this->highScoresPaintable = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
        $randomLevel = $this->getNextRandom_0();
        $this->gameCanvas = $this->createRunnable_1($randomLevel);
        $this->basicColor = $this->gameCanvas->getLayerManager_0()->getForegroundBasicColor_0();
        $this->getRealHighScoresPaintable_0()->setBasicColorP_1($this->basicColor);
        $this->gameCanvas->setGameCanvasStartListener_1($this);
        $gameInfo = $this->gameCanvas->getLayerManager_0()->getGameInfo_0();
        $this->getHighScoresFactoryInterface_0()->fetchHighScores_2($gameInfo, $this->highScoresHelper);
    }
    public function start_0() {
        $gameCanvas = $this->gameCanvas;
        \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Game Thread in DemoCanvas: ')->append_1(\JV::toString_1($this->stringUtil, $gameCanvas))->toString_0(), $this, $this->commonStrings->START);
        $this->canvasThread = $this->threadFactoryUtil->getInstanceGameCanvasRunnable_1($gameCanvas);
        $this->gameCanvas->setThread_1($this->canvasThread);
        $this->threadFactoryUtil->start_1($this->canvasThread);
        if (($this->getWait_0() == \org\allbinary\game\displayable\canvas\NullWaitGameRunnable::getInstance_0()->WAIT)) {
            $this->setWait_1($this->getTempWait_0());
        }
    }
    public function preDemoProcess_0() {
        if (((!$this->gameCanvas->isInitialized_0()) || (\JR::same($this->gameCanvas->getTitle_0(), \org\allbinary\game\displayable\canvas\NullGameCanvas::$NO_GAME)))) {
            if (\org\allbinary\media\audio\AllBinaryMediaManager::update_0()) {
                if ((!\org\allbinary\media\audio\PrimaryPlayerQueueFactory::getInstance_0()->process_0())) {
                    \org\allbinary\media\audio\SecondaryPlayerQueueFactory::getInstance_0()->process_0();
                }
            }
        }
        $this->overlayPaintable->update_0();
    }
    public function process_0() {
        parent::process_0();
        $this->getMenuInputProcessor_0()->processInputList_0();
        $this->preDemoProcess_0();
        if (($this->state == 0)) {
            $indexedAnimationBehavior = ($this->getSpecialAnimationInterface_0()->getAnimationBehavior_0());
            if (($indexedAnimationBehavior->loopIndex < 1)) {
                $this->timeDelayHelper->setStartTimeTNT_0();
            }
            $demoGameMidlet = $this->getCustomCommandListener_0();
            if (((!\JR::same($this->gameCanvas, \org\allbinary\game\displayable\canvas\NullGameCanvas::getInstance_0())) && $this->gameCanvas->isGameOver_0())) {
                $this->stopGameDemo_0();
                $randomLevel = $this->getNextRandom_0();
                $gameInfo = $this->gameCanvas->getLayerManager_0()->getGameInfo_0();
                $gameInfo->setCurrentLevel_1($randomLevel);
                $this->gameCanvas->setGameOver_1(false);
                $this->start_0();
            } else if (((\JR::same($this->gameCanvas, \org\allbinary\game\displayable\canvas\NullGameCanvas::getInstance_0())) && $demoGameMidlet->isReady_0())) {
                if ((!$this->demoGameRunnable->isRunning_0())) {
                    $this->startDemoGame_0();
                    $this->demoGameRunnable->setRunning_1(true);
                    $thread = $this->threadFactoryUtil->getInstanceForRunnable_1($this->demoGameRunnable);
                    $this->demoGameRunnable->setThread_1($thread);
                    $this->threadFactoryUtil->start_1($thread);
                }
            }
        }
    }
    public function startDemoGame_0() {
        \org\allbinary\game\displayable\canvas\DemoCanvasProgressUtil::showProgress_1($this);
    }
    public function stopGameDemo_0() {
        if ((!\JR::same($this->gameCanvas, \org\allbinary\game\displayable\canvas\NullGameCanvas::getInstance_0()))) {
            $this->logUtil->putF_3('Set Running False', $this, 'stopGameDemo');
            $this->gameCanvas->setRunning_1(false);
        }
        \org\allbinary\thread\ThreadUtil::getInstance_0()->join_1($this->canvasThread);
    }
    public function showGamePaintable_0() {
        $METHOD_NAME = 'showGamePaintable';
        \org\allbinary\logic\communication\log\PreLogUtil::put_3($this->commonStrings->START, $this, $METHOD_NAME);
        $isDefault = \org\allbinary\J2MEUtil::isHTML_0();
        if ((((!\JR::same($this->gameCanvas, \org\allbinary\game\displayable\canvas\NullGameCanvas::getInstance_0())) && ((($this->gameCanvas->isRunning_0() || $isDefault) || \org\allbinary\game\layer\SWTUtil::$isSWT))) && (!((\JR::same($this->gameCanvas->getType_0(), \org\allbinary\game\displayable\canvas\NullGameCanvas::$TYPE)))))) {
            $this->gameRunnable = $this->gameCanvas->gameRunnable;
            \org\allbinary\logic\communication\log\PreLogUtil::put_3('Showing Game', $this, $METHOD_NAME);
            $this->setPaintableInterface_1($this->gameCanvas);
        } else {
            $this->gameRunnable = \org\allbinary\game\displayable\canvas\NullWaitGameRunnable::getInstance_0();
            \org\allbinary\logic\communication\log\PreLogUtil::put_3('Not Showing Game', $this, $METHOD_NAME);
            $this->setPaintableInterface_1($this->getDefaultPaintableInterface_0());
        }
    }
    public function isReadyForStateChange_0() {
        return ((!$this->demoGameRunnable->isRunning_0()) && $this->gameCanvas->isInitialized_0());
    }
    public function processGame_0() {
        $this->gameRunnable->run_0();
        if (((!$this->specialAnimationInterface->isComplete_0()) && $this->isReadyForStateChange_0())) {
            $this->specialAnimationInterface->nextFrame_0();
        }
        if (($this->timeDelayHelper->isTimeTNT_0() && $this->isReadyForStateChange_0())) {
            $this->demoStateChange_0();
        } else {
            $this->process_0();
        }
    }
    public function run_0() {
        $this->logUtil->putF_3($this->commonStrings->START_RUNNABLE, $this, $this->commonStrings->RUN);
        try {
            $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
            $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
            $openGLFeatureFactory = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0();
            $progressCanvas->addNormalPortion_2(50, 'Demo Thread');
            $this->setCurrentThread_0();
            $this->setRunning_1(true);
            if ($features->isFeature_1(\org\allbinary\game\configuration\feature\MainFeatureFactory::getInstance_0()->LOAD_ONDEMAND)) {
                $progressCanvas->end_0();
            } else {
                $progressCanvas->addNormalPortion_2(50, 'Demo Thread Running');
            }
            $this->fullScreenUtil->initOnRun_2($this, $this->getCustomCommandListener_0());
            $this->initMenu_0();
            $this->initPostPaint_0();
            $this->updateDemoState_0();
            if ($features->isDefault_1($openGLFeatureFactory->OPENGL_AS_GAME_THREAD)) {
                while (((\JR::same($this->gameCanvas, \org\allbinary\game\displayable\canvas\NullGameCanvas::getInstance_0())) || (!$this->gameCanvas->isInitialized_0()))) {
                    $this->loopTimeHelper->setStartTimeTNT_0();
                    $this->processGame_0();
                    $this->processLoopSleep_0();
                }
                $demoGameRunnable = (new \org\allbinary\game\displayable\canvas\DemoGameRunnable())->jinit_DemoGameRunnable_1($this);
                $currentDisplayableFactory = \org\allbinary\graphics\opengles\CurrentDisplayableFactory::getInstance_0();
                $currentDisplayableFactory->setRunnable_1($demoGameRunnable);
                $currentDisplayableFactory->setMyCanvas_1($this);
                \org\allbinary\graphics\opengles\OpenGLThreadUtil::getInstance_0()->onResume_0();
            }
            if (($features->isDefault_1($openGLFeatureFactory->OPENGL_AS_GAME_THREAD) || \org\allbinary\J2MEUtil::isHTML_0())) {
                $demoGameRunnable = (new \org\allbinary\game\displayable\canvas\DemoGameRunnable())->jinit_DemoGameRunnable_1($this);
                $currentDisplayableFactory = \org\allbinary\graphics\opengles\CurrentDisplayableFactory::getInstance_0();
                $currentDisplayableFactory->setRunnable_1($demoGameRunnable);
                $currentDisplayableFactory->setMyCanvas_1($this);
            } else {
                $this->runCanvasLoop_0();
            }
        } catch (\Throwable $jxN115878) {
            $jcN115878 = \JR::caught($jxN115878);
            if (($jcN115878 instanceof \java\lang\Exception)) {
                $e = $jcN115878;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            } else {
                throw $jxN115878;
            }
        }
        $this->logUtil->putF_3($this->commonStrings->END_RUNNABLE, $this, $this->commonStrings->RUN);
    }
    public function runCanvasLoop_0() {
        while ($this->isRunning_0()) {
            $this->run3_0();
        }
        $this->end_0();
    }
    public function run3_0() {
        $this->loopTimeHelper->setStartTimeTNT_0();
        $this->processGame_0();
        $this->processLoopSleep_0();
    }
    public function setRunning_1($running) {
        parent::setRunning_1($running);
        try {
            $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
            $openGLFeatureFactory = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0();
            if ($running) {
            } else {
                if (((($features->isDefault_1($openGLFeatureFactory->OPENGL) || \org\allbinary\J2MEUtil::isHTML_0())) || \org\allbinary\game\layer\SWTUtil::$isSWT)) {
                    $currentDisplayableFactory = \org\allbinary\graphics\opengles\CurrentDisplayableFactory::getInstance_0();
                    $currentDisplayableFactory->clearRunnable_0();
                    $this->end_0();
                }
            }
        } catch (\Throwable $jxN117357) {
            $jcN117357 = \JR::caught($jxN117357);
            if (($jcN117357 instanceof \java\lang\Exception)) {
                $e = $jcN117357;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->SET_RUNNING, $e);
            } else {
                throw $jxN117357;
            }
        }
    }
    public function end_0() {
        $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $this->baseGameStatistics->add_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(self::$BOT_GAME_STATS)->append_1($this->baseGameStatistics->toString_0())->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE)->toString_0());
        $this->baseGameStatistics->init_0();
        if ($features->isFeature_1(\org\allbinary\game\configuration\feature\MainFeatureFactory::getInstance_0()->LOAD_ONDEMAND)) {
            $progressCanvas->start_0();
        }
        $this->logUtil->putF_3('Demo End', $this, $this->commonStrings->RUN);
        $this->close_0();
        \org\allbinary\graphics\displayable\event\DisplayChangeEventHandler::getInstance_0()->removeListener_1($this);
        $this->stopGameDemo_0();
    }
    public function setGameState_1($gameState) {
    }
    public function getGameState_0() {
        return $this->gameStateFactory->PLAYING_GAME_STATE;
    }
    public function getGameCanvasRunnableInterface_0() {
        return $this->gameCanvas;
    }
    public function isDemoLoading_0() {
        $gameCanvas = $this->gameCanvas;
        if ((\JR::same($gameCanvas, \org\allbinary\game\displayable\canvas\NullGameCanvas::getInstance_0()))) {
            return true;
        } else if ($gameCanvas->isInitialized_0()) {
            return false;
        }
        return true;
    }
    public function getState_0() {
        return $this->state;
    }
    public function setState_1($state) {
        $this->state = $state;
    }
    public function isHighScoreSubmitted_0() {
        $this->logUtil->putF_3('Wow the AI got a high score!', $this, 'isHighScoreSubmitted');
        return false;
    }
    public function getRealHighScoresPaintable_0() {
        return $this->realHighScoresPaintable;
    }
    public function setSpecialAnimationInterface_1($specialAnimationInterface) {
        $specialAnimationInterface->setFrame_1(0);
        $this->specialAnimationInterface = $specialAnimationInterface;
    }
    public function getSpecialAnimationInterface_0() {
        return $this->specialAnimationInterface;
    }
    public function setPaintableInterface_1($paintableInterface) {
        $this->paintableInterface = $paintableInterface;
    }
    public function getPaintableInterface_0() {
        return $this->paintableInterface;
    }
    public function setDefaultPaintableInterface_1($defaultPaintableInterface) {
        $this->defaultPaintableInterface = $defaultPaintableInterface;
    }
    public function getDefaultPaintableInterface_0() {
        return $this->defaultPaintableInterface;
    }
    public function getHighScoresFactoryInterface_0() {
        return $this->highScoresFactoryInterface;
    }
    public function setMenuInputProcessor_1($menuInputProcessor) {
        $this->menuInputProcessor = $menuInputProcessor;
    }
    public function getMenuInputProcessor_0() {
        return $this->menuInputProcessor;
    }
    public function getMenuForm_0() {
        return $this->menuForm;
    }
    public function setMenuForm_1($menuForm) {
        $this->menuForm = $menuForm;
    }
    public function isInitialized_0() {
        return $this->initialized;
    }
    public function getOverlayPaintable_0() {
        return $this->overlayPaintable;
    }
    public function setBasicGameDemoPaintable_1($basicGameDemoPaintable) {
        $this->basicGameDemoPaintable = $basicGameDemoPaintable;
    }
    public function getBasicGameDemoPaintable_0() {
        return $this->basicGameDemoPaintable;
    }
    public function setTempWait_1($tempWait) {
        $this->tempWait = $tempWait;
    }
    public function getTempWait_0() {
        return $this->tempWait;
    }
    public function isSingleThread_0() {
        return (\org\allbinary\graphics\opengles\OpenGLFeatureUtil::getInstance_0()->isAnyThreed_0() || \org\allbinary\game\layer\SWTUtil::$isSWT);
    }
    public function isRunningInAnotherThread_0() {
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $openGLFeatureFactory = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0();
        if ($features->isDefault_1($openGLFeatureFactory->OPENGL_AS_GAME_THREAD)) {
            return true;
        } else {
            return $this->isRunning_0();
        }
    }
    public function getGameInitializationInterfaceFactoryInterface_0() {
        return $this->gameInitializationInterfaceFactoryInterface;
    }
    public function getType_0() {
        return self::$TYPE;
    }
    public function getTitle_0() {
        return parent::getTitle_0();
    }
    public function isPaused_0() {
        return parent::isPaused_0();
    }
}

\org\allbinary\game\displayable\canvas\DemoCanvas::jclinit();

