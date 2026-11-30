<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\midlet;

class GameMidlet extends \org\allbinary\midlet\ProgressMidlet implements \javax\microedition\lcdui\CommandListener {
    public $enumerationUtil = null;
    public $basicColorFactory = null;
    public $features = null;
    public $midletStrings = null;
    public $myCommandsFactory = null;
    public $gameStrings = null;
    public $gameAdStateFactory = null;
    public $gameStateFactory = null;
    public $tsUtil = null;
    public $DISPLAYABLE = null;
    public $COMMAND_NAME = null;
    public $NO_COMMAND = null;
    public $NO_DISPLAYABLE = null;
    public $COMMAND_ACTION = null;
    public $PAUSE_APP_BACKGROUND = null;
    public $UN_PAUSE_APP_BACKGROUND = null;
    public $aboutCommandProcessor = null;
    public $webCommandProcessor = null;
    public $gameMidletStateFactory = null;
    public $gameStartTimeHelper = null;
    public $fullScreenUtil = null;
    public $debugInterface = null;
    public $allbinaryGameCanvasRunnableInterface = null;
    public $thread = null;
    public $loadGameForm = null;
    public $isFullScreen = false;
    public $resized = false;
    public $startedBefore = false;
    public static $jci_GameMidlet = false;

    public static function jclinit() {
        if (self::$jci_GameMidlet) {
            return;
        }
        self::$jci_GameMidlet = true;
    }

    public function initFields_GameMidlet() {
        $this->enumerationUtil = \org\allbinary\util\EnumerationUtil::getInstance_0();
        $this->basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        $this->features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $this->midletStrings = \org\allbinary\midlet\MidletStrings::getInstance_0();
        $this->myCommandsFactory = \org\allbinary\graphics\displayable\command\MyCommandsFactory::getInstance_0();
        $this->gameStrings = \org\allbinary\game\GameStrings::getInstance_0();
        $this->gameAdStateFactory = \org\allbinary\business\advertisement\GameAdStateFactory::getInstance_0();
        $this->gameStateFactory = \org\allbinary\game\state\GameStateFactory::getInstance_0();
        $this->tsUtil = \org\allbinary\TsUtil::getInstance_0();
        $this->DISPLAYABLE = ' Displayable: ';
        $this->COMMAND_NAME = 'command Name/Label: ';
        $this->NO_COMMAND = 'No Command';
        $this->NO_DISPLAYABLE = 'No Displayable';
        $this->COMMAND_ACTION = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('GameMidlet::')->append_1($this->midletStrings->COMMAND_ACTION)->toString_0();
        $this->PAUSE_APP_BACKGROUND = 'pauseAppBackground';
        $this->UN_PAUSE_APP_BACKGROUND = 'unPauseAppBackground';
        $this->aboutCommandProcessor = \org\allbinary\graphics\displayable\screen\AboutCommandProcessor::getInstance_0();
        $this->webCommandProcessor = \org\allbinary\graphics\displayable\screen\WebCommandProcessor::getInstance_0();
        $this->gameMidletStateFactory = \org\allbinary\game\midlet\GameMidletStateFactory::getInstance_0();
        $this->gameStartTimeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(240);
        $this->fullScreenUtil = \org\allbinary\canvas\FullScreenUtil::getInstance_0();
        $this->allbinaryGameCanvasRunnableInterface = \org\allbinary\game\displayable\canvas\NullGameCanvasRunnable::$NULL_GAME_CANVAS_RUNNABLE;
        $this->thread = \org\allbinary\thread\NullThread::$NULL_THREAD;
        $this->startedBefore = false;
        return $this;
    }
    public function jinit_GameMidlet_1($clientInformationFactory) {
        $this->jinit_ProgressMidlet_1($clientInformationFactory);
        $this->initFields_GameMidlet();
        \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->initWithRange_2(0x291, 6);
        $this->loadGameForm = \org\allbinary\graphics\displayable\screen\CommandForm::getNullCommandForm_0();
        $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
        $progressCanvas->init_1($this);
        \org\allbinary\game\configuration\event\GameFeatureEventHandler::getInstance_0()->addListenerInterface_1(\org\allbinary\game\configuration\event\ChangedGameFeatureListener::getInstance_0());
        \org\allbinary\game\configuration\persistance\GamePersistanceSingleton::getInstance_0()->clear_0();
        $this->debugInterface = \org\allbinary\debug\DebugFactory::getInstance_0();
        $this->init_0();
        return $this;
    }
    public function init_0() {
    }
    public function setDemo_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function createGame_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function mediaShutdown_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function stopAll_0() {
    }
    public function pauseApp_0() {
        $this->pauseAppBackground_1(true);
        $gameAdState = $this->gameAdStateFactory->getCurrentInstance_0();
        $gameAdState->getAdvertisements_0()->stopAll_0();
    }
    public function pauseAppBackground_1($background) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->PAUSE_APP_BACKGROUND);
        if ((!\JR::same($this->allbinaryGameCanvasRunnableInterface, \org\allbinary\game\displayable\canvas\NullGameCanvasRunnable::$NULL_GAME_CANVAS_RUNNABLE))) {
            $this->allbinaryGameCanvasRunnableInterface->pause_0();
        } else {
            $this->logUtil->putF_3('<<<<<< Null', $this, $this->PAUSE_APP_BACKGROUND);
        }
        \org\allbinary\input\AllBinarySensorManager::getInstance_0()->shutdown_0();
    }
    public function unPauseApp_0() {
        $this->unPauseAppBackground_1(true);
        $gameAdState = $this->gameAdStateFactory->getCurrentInstance_0();
        $gameAdState->getAdvertisements_0()->startAll_0();
    }
    public function unPauseAppBackground_1($background) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->UN_PAUSE_APP_BACKGROUND);
        \org\allbinary\input\AllBinarySensorManager::getInstance_0()->init_0();
        $gameCanvasRunnableInterface = $this->allbinaryGameCanvasRunnableInterface;
        if ((!\JR::same($gameCanvasRunnableInterface, \org\allbinary\game\displayable\canvas\NullGameCanvasRunnable::$NULL_GAME_CANVAS_RUNNABLE))) {
            $gameCanvasRunnableInterface->unPause_0();
        } else {
            $this->logUtil->putF_3('<<<<<< Null', $this, $this->UN_PAUSE_APP_BACKGROUND);
        }
    }
    public function destroyAppInRunnable_2($unconditional, $isProgress) {
        $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
        if ($isProgress) {
            $progressCanvas->start_0();
            $this->commandAction_2($this->myCommandsFactory->SET_DISPLAYABLE, $progressCanvas);
        }
        $this->destroyApp_1($unconditional);
        if ($isProgress) {
            $progressCanvas->end_0();
        }
    }
    public function destroyApp_1($unconditional) {
        $METHOD_NAME = 'GameMidlet::destroyApp';
        try {
            \org\allbinary\logic\communication\log\PreLogUtil::put_3(\org\allbinary\canvas\GameStatisticsFactory::getInstance_0()->toString_0(), $this, $METHOD_NAME);
            $gameAdState = $this->gameAdStateFactory->getCurrentInstance_0();
            $gameAdState->getAdvertisements_0()->stopAll_0();
            if ((!$this->isDestroyed_0())) {
                $this->stopGameCanvasRunnableInterface_0();
                $this->setGameCanvasRunnableInterface_1(\org\allbinary\game\displayable\canvas\NullGameCanvasRunnable::$NULL_GAME_CANVAS_RUNNABLE);
                $this->mediaShutdown_0();
            } else {
                $this->logUtil->putF_3('Midlet Managment Error: Midlet Should Only Be Destroyed Once', $this, $METHOD_NAME);
            }
            parent::destroyApp_1(true);
            \org\allbinary\logic\communication\log\PreLogUtil::put_3($this->commonStrings->END, $this, $METHOD_NAME);
        } catch (\Throwable $jxN103445) {
            $jcN103445 = \JR::caught($jxN103445);
            if (($jcN103445 instanceof \java\lang\Exception)) {
                $e = $jcN103445;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $METHOD_NAME, $e);
            } else {
                throw $jxN103445;
            }
        }
        $this->logUtil->putF_3($this->commonStrings->END, $this, $METHOD_NAME);
    }
    public function startApp_0() {
        try {
            $gameAdState = $this->gameAdStateFactory->getCurrentInstance_0();
            $gameAdState->getAdvertisements_0()->startAll_0();
            $START_APP = 'startApp';
            $this->logUtil->putF_3($this->commonStrings->START, $this, $START_APP);
            $gameCanvasRunnableInterface = $this->allbinaryGameCanvasRunnableInterface;
            if ((\JR::same($gameCanvasRunnableInterface, \org\allbinary\game\displayable\canvas\NullGameCanvasRunnable::$NULL_GAME_CANVAS_RUNNABLE))) {
                $this->gameMidletStateFactory->setCurrentGameState_1($this->gameStateFactory->NO_GAME_STATE);
                $this->setDemo_0();
            } else {
                $this->logUtil->putF_3('GameCanvasRunnableInterface is available', $this, $START_APP);
                if ((\JR::same($gameCanvasRunnableInterface, $this->getCurrentDisplayable_0()))) {
                    $this->unPauseAppBackground_1(false);
                } else {
                    $this->logUtil->putF_3('GameCanvasRunnableInterface is not current displayable', $this, $START_APP);
                }
            }
        } catch (\Throwable $jxN104025) {
            $jcN104025 = \JR::caught($jxN104025);
            if (($jcN104025 instanceof \java\lang\Exception)) {
                $e = $jcN104025;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'startApp', $e);
            $this->destroyApp_1(false);
            $this->notifyDestroyed_0();
            } else {
                throw $jxN104025;
            }
        }
    }
    public function commandAction_2($command, $displayable) {
        try {
            $displayableAsString = $this->NO_DISPLAYABLE;
            if (($displayable !== null)) {
                $displayableAsString = $displayable->toString_0();
            }
            $label = $this->NO_COMMAND;
            if (($command !== null)) {
                $label = $command->getLabel_0();
            }
            \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->COMMAND_NAME)->append_1($label)->append_1($this->DISPLAYABLE)->append_1($displayableAsString)->toString_0(), $this, $this->COMMAND_ACTION);
            $gameCommandsFactory = \org\allbinary\game\commands\GameCommandsFactory::getInstance_0();
            $allbinaryGameCanvasRunnableInterface = $this->allbinaryGameCanvasRunnableInterface;
            $gameCanvasRunnableInterface = $allbinaryGameCanvasRunnableInterface;
            if ((\JR::same($command, $gameCommandsFactory->SHOW_GAME_CANVAS))) {
                if (((!\JR::same($this->getDisplay_0()->getCurrent_0(), $gameCanvasRunnableInterface)) && ($allbinaryGameCanvasRunnableInterface->getType_0() != \org\allbinary\game\displayable\canvas\NullGameCanvasRunnable::$NULL_GAME_CANVAS_RUNNABLE->getType_0()))) {
                    $this->setDisplay_1($gameCanvasRunnableInterface);
                }
                $this->unPauseAppBackground_1(false);
            } else if ((\JR::same($command, $gameCommandsFactory->CLOSE_AND_SHOW_GAME_CANVAS))) {
                $menuListener = $displayable;
                $menuListener->close_0();
                $this->setDisplay_1($gameCanvasRunnableInterface);
                $this->unPauseAppBackground_1(false);
            } else if ((\JR::same($command, $gameCommandsFactory->EXIT_COMMAND))) {
                if ((\org\allbinary\game\midlet\GameMidletEventHandler::getInstance_0()->getEventListenerInterfaceListP_0()->size_0() == 0)) {
                    $this->exitProgress_1(true);
                }
                \org\allbinary\game\midlet\GameMidletEventHandler::getInstance_0()->fireEvent_1((new \org\allbinary\game\midlet\DemoGameMidletEvent())->jinit_DemoGameMidletEvent_2($this, \org\allbinary\game\midlet\DemoGameMidletStateFactory::getInstance_0()->NONE));
            } else if ((\JR::same($command, $gameCommandsFactory->EXIT_WITHOUT_PROGRESS_COMMAND))) {
                $this->exitProgress_1(false);
            } else if ((((\JR::same($command, $gameCommandsFactory->START_COMMAND)) || (\JR::same($command, $gameCommandsFactory->RESTART_COMMAND))) || (\JR::same($command, $gameCommandsFactory->CONTINUE_COMMAND)))) {
                if (((!\JR::same($this->gameMidletStateFactory->getCurrentGameState_0(), $this->gameStateFactory->PLAYING_GAME_STATE)) || (\JR::same($command, $gameCommandsFactory->RESTART_COMMAND)))) {
                    if ($this->gameStartTimeHelper->isTimeTNT_0()) {
                        if (((\JR::same($command, $gameCommandsFactory->START_COMMAND)) && $this->isDemoLoading_0())) {
                            $this->logUtil->putF_3('Trying to Start Game Before Loading Complete', $this, $this->midletStrings->COMMAND_ACTION);
                        } else {
                            $this->startedBefore = true;
                            $this->createGame_0();
                            $this->gameMidletStateFactory->setCurrentGameState_1($this->gameStateFactory->PLAYING_GAME_STATE);
                        }
                    } else {
                        $this->logUtil->putF_3('Starting Game Too Often', $this, $this->midletStrings->COMMAND_ACTION);
                    }
                } else {
                    $this->logUtil->putF_3('Already in playing state', $this, $this->COMMAND_ACTION);
                }
            } else if ((\JR::same($command, $gameCommandsFactory->BUY_COMMAND))) {
                $inApplicationPurchaseFactory = \org\allbinary\logic\system\security\licensing\InApplicationPurchaseFactory::getInstance_0();
                $list = \org\allbinary\logic\system\security\licensing\LockableFeatureFactory::getInstance_0()->getList_0();
                $lockableFeature = $list->get_1(0);
                if ((($list->size_0() > 0) && (!$inApplicationPurchaseFactory->isPurchased_1($lockableFeature)))) {
                    $inApplicationPurchaseFactory->purchase_1($lockableFeature);
                } else {
                    \org\allbinary\game\input\TextNotificationUtil::getInstance_0()->fireSuccess_1('Already Purchased');
                }
            } else if ((\JR::same($command, $gameCommandsFactory->QUIT_COMMAND))) {
                if ($this->gameStartTimeHelper->isTimeTNT_0()) {
                    if (($displayable instanceof \org\allbinary\game\score\displayable\HighScoreTextBox)) {
                        $menuListener = $displayable;
                        $menuListener->close_0();
                    }
                    $this->stopGameCanvasRunnableInterface_0();
                    $this->gameMidletStateFactory->setCurrentGameState_1($this->gameStateFactory->NO_GAME_STATE);
                    $this->setDemo_0();
                }
            } else if ((\JR::same($command, $this->myCommandsFactory->RESUME_COMMAND))) {
                $this->unPauseAppBackground_1(false);
            } else if ((\JR::same($command, $this->myCommandsFactory->PAUSE_COMMAND))) {
                $this->pauseAppBackground_1(false);
            } else if ((\JR::same($command, $this->myCommandsFactory->SET_DISPLAYABLE))) {
                $this->pauseAppBackground_1(false);
                $this->setDisplay_1($displayable);
            } else if ((\JR::same($command, $gameCommandsFactory->SET_MENU_DISPLAYABLE))) {
                $this->pauseAppBackground_1(false);
                $menuListener = $displayable;
                $menuListener->open_0();
                $this->setDisplay_1($displayable);
            } else if ((\JR::same($command, $gameCommandsFactory->START_TRACE))) {
                $this->debugInterface->start_0();
                $gameCanvas = $allbinaryGameCanvasRunnableInterface;
                $gameCanvas->addCommand_1($gameCommandsFactory->STOP_TRACE);
                $gameCanvas->removeCommand_1($gameCommandsFactory->START_TRACE);
            } else if ((\JR::same($command, $gameCommandsFactory->STOP_TRACE))) {
                $this->pauseAppBackground_1(false);
                $this->debugInterface->stop_0();
                $this->unPauseAppBackground_1(false);
                $gameCanvas = $allbinaryGameCanvasRunnableInterface;
                $gameCanvas->addCommand_1($gameCommandsFactory->START_TRACE);
                $gameCanvas->removeCommand_1($gameCommandsFactory->STOP_TRACE);
            } else if ((\JR::same($command, $gameCommandsFactory->DEFAULT_OPTIONS))) {
                $tempDisplayable = $displayable;
                if (($tempDisplayable instanceof \org\allbinary\game\configuration\GameOptionsForm)) {
                    \org\allbinary\game\configuration\feature\GameFeatureFormUtil::getInstance_0()->setDefault_1($tempDisplayable);
                }
            } else if ((\JR::same($command, \org\allbinary\game\displayable\canvas\GameInputMappingInstructionsCanvas::$DISPLAY))) {
                $tempDisplayable = $displayable;
                if (($tempDisplayable instanceof \org\allbinary\game\displayable\canvas\GameInputMappingCanvas)) {
                    $gameInputMappingCanvas = $tempDisplayable;
                    $gameInputMappingCanvas->update_0();
                }
                $this->commandAction_2($gameCommandsFactory->SET_MENU_DISPLAYABLE, $this->getInputMappingInstructionsCanvas_0());
            } else if (\org\allbinary\game\score\HighScoreCommandsFactory::getInstance_0()->isHighScoreCommand_1($command)) {
                $tempDisplayable = $displayable;
                if (($tempDisplayable instanceof \org\allbinary\game\score\displayable\HighScoresCanvas)) {
                    $highScoresCanvas = $tempDisplayable;
                    $highScoresCanvas->updateCommand_1($command);
                }
            } else if ((\JR::same($command, \org\allbinary\game\score\HighScoreCommands::getInstance_0()->DISPLAY))) {
                $this->commandAction_2($gameCommandsFactory->SET_MENU_DISPLAYABLE, $this->createHighScoresCanvas_0());
            } else if ((\JR::same($command, \org\allbinary\game\displayable\canvas\GameInputMappingInstructionsCanvas::$CLOSE))) {
                $menuListener = $displayable;
                $menuListener->close_0();
                $this->commandAction_2(\org\allbinary\game\displayable\canvas\GameInputMappingCanvas::$DISPLAY, \javax\microedition\lcdui\NullCanvas::$NULL_CANVAS);
            } else if ((\JR::same($command, \org\allbinary\game\displayable\canvas\GameInputMappingCanvas::$DISPLAY))) {
                if (\org\allbinary\J2MEUtil::isHTML_0()) {
                    $this->pauseAppBackground_1(false);
                }
                $this->commandAction_2($gameCommandsFactory->SET_MENU_DISPLAYABLE, $this->getInputMappingCanvas_0());
            } else if ((\JR::same($command, \org\allbinary\game\displayable\canvas\GameInputMappingCanvas::$DEFAULT))) {
                $tempDisplayable = $displayable;
                if (($tempDisplayable instanceof \org\allbinary\game\displayable\canvas\GameInputMappingCanvas)) {
                    $gameInputMappingCanvas = $tempDisplayable;
                    $gameInputMappingCanvas->setDefault_0();
                }
            } else if ((\JR::same($command, \org\allbinary\game\configuration\InGameOptionsForm::$DISPLAY))) {
                $this->pauseAppBackground_1(false);
                $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
                $progressCanvas->addNormalPortion_2(50, 'In Game Options');
                $layerManager = $this->createGameLayerManager_0();
                $inGameOptionsFormFactory = \org\allbinary\game\configuration\InGameOptionsFormFactory::getInstance_0();
                $inGameOptionsFormFactory->init_5($this, (new \org\allbinary\game\configuration\InGameFeatures())->jinit_InGameFeatures_0(), 'Options In Game', $layerManager->getBackgroundBasicColor_0(), $layerManager->getForegroundBasicColor_0());
                $inGameOptionsForm = $inGameOptionsFormFactory->get_0();
                $inGameOptionsForm->setItemStateListener_1($allbinaryGameCanvasRunnableInterface);
                $this->commandAction_2($gameCommandsFactory->SET_MENU_DISPLAYABLE, $inGameOptionsForm);
            } else if ((\JR::same($command, \org\allbinary\game\configuration\InGameOptionsForm::$DEFAULT))) {
                $inGameOptionsForm = \org\allbinary\game\configuration\InGameOptionsFormFactory::getInstance_0()->get_0();
                \org\allbinary\game\configuration\feature\GameFeatureFormUtil::getInstance_0()->setDefault_1($inGameOptionsForm);
            } else if ((\JR::same($command, $gameCommandsFactory->DISPLAY_OPTIONS))) {
                \org\allbinary\media\audio\AllBinaryMediaManager::setMuted_1(true);
                $this->stopAll_0();
                $mainFeatureFactory = \org\allbinary\game\configuration\feature\MainFeatureFactory::getInstance_0();
                $this->isFullScreen = $this->features->isFeature_1($mainFeatureFactory->FULL_SCREEN);
                \org\allbinary\graphics\ResizableListenerHandler::getInstance_0()->fireEvent_1(true);
                $this->setResized_1(false);
                $this->commandAction_2($gameCommandsFactory->SET_MENU_DISPLAYABLE, $this->getGameOptionsForm_0());
            } else if ((\JR::same($command, $gameCommandsFactory->CLOSE_OPTIONS))) {
                \org\allbinary\graphics\ResizableListenerHandler::getInstance_0()->fireEvent_1(false);
                $this->commandAction_2($gameCommandsFactory->CLOSE_AND_SHOW_GAME_CANVAS, $displayable);
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Close isFullScreen/change: ');
                $stringBuffer->appendboolean_1($this->isFullScreen);
                $stringBuffer->appendboolean_1($this->fullScreenUtil->isScreenChange_1($this->isFullScreen));
                $stringBuffer->append_1(' isResized: ');
                $stringBuffer->appendboolean_1($this->isResized_0());
                \org\allbinary\logic\communication\log\PreLogUtil::put_3($stringBuffer->toString_0(), $this, $this->COMMAND_ACTION);
                if (($this->isResized_0() || $this->fullScreenUtil->isScreenChange_1($this->isFullScreen))) {
                    $this->updateFullScreen_0();
                }
                \org\allbinary\media\audio\AllBinaryMediaManager::setMuted_1(false);
            } else if ((\JR::same($command, $gameCommandsFactory->DISPLAY_LOAD_FORM))) {
                $this->pauseAppBackground_1(false);
                $keyValuePersistance = \org\allbinary\game\configuration\persistance\GamePersistanceSingleton::getInstance_0();
                $keyValuePersistance->clear_0();
                $keyValuePersistance->loadAll_1($this->abeClientInformation);
                if ((\JR::same($this->getLoadGameForm_0(), \org\allbinary\graphics\displayable\screen\CommandForm::getNullCommandForm_0()))) {
                    $layerManager = $this->createGameLayerManager_0();
                    $this->setLoadGameForm_1((new \org\allbinary\game\configuration\LoadGameForm())->jinit_LoadGameForm_4($this, 'Load Game', $layerManager->getBackgroundBasicColor_0(), $layerManager->getForegroundBasicColor_0()));
                } else {
                    $this->getLoadGameForm_0()->update_0();
                }
                $this->commandAction_2($gameCommandsFactory->SET_MENU_DISPLAYABLE, $this->getLoadGameForm_0());
            } else if ((\JR::same($command, $gameCommandsFactory->LOAD_FILE))) {
                $loadGameForm = $this->getLoadGameForm_0();
                $index = $loadGameForm->getSelectedId_0();
                if (($index != -1)) {
                    $keyValuePersistance = \org\allbinary\game\configuration\persistance\GamePersistanceSingleton::getInstance_0();
                    $this->setStartStateHashtable_1($keyValuePersistance->get_1($index));
                    $menuListener = $this->getLoadGameForm_0();
                    $menuListener->close_0();
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3(\org\allbinary\input\motion\gesture\observer\BasicMotionGesturesHandler::getInstance_0()->toString_0(), $this, $this->COMMAND_ACTION);
                    $this->commandAction_2($gameCommandsFactory->START_COMMAND, \javax\microedition\lcdui\NullCanvas::$NULL_CANVAS);
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3(\org\allbinary\input\motion\gesture\observer\BasicMotionGesturesHandler::getInstance_0()->toString_0(), $this, $this->COMMAND_ACTION);
                }
            } else if ((\JR::same($command, $gameCommandsFactory->DELETE_FILE))) {
                $loadGameForm = $this->getLoadGameForm_0();
                $index = $loadGameForm->getSelectedText_0();
                if (($index != -1)) {
                    $keyValuePersistance = \org\allbinary\game\configuration\persistance\GamePersistanceSingleton::getInstance_0();
                    $keyValuePersistance->delete_2($this->abeClientInformation, $index);
                    $keyValuePersistance->clear_0();
                    $keyValuePersistance->loadAllSize_2($this->abeClientInformation, 1);
                    $this->getLoadGameForm_0()->update_0();
                }
            } else if ((\JR::same($command, $gameCommandsFactory->SAVE))) {
                $keyValuePersistance = \org\allbinary\game\configuration\persistance\GamePersistanceSingleton::getInstance_0();
                $this->pauseAppBackground_1(false);
                $keyValuePersistance->save_2($this->abeClientInformation, $this->getCurrentStateHashtable_0());
                $this->unPauseAppBackground_1(false);
            } else if ((\JR::same($command, \org\allbinary\game\score\displayable\HighScoreUtil::$SUBMIT_TEXTBOX_COMMAND))) {
                $this->logUtil->putF_3('Submitted Score', $this, $this->COMMAND_ACTION);
                if (($displayable instanceof \org\allbinary\game\score\displayable\HighScoreTextBox)) {
                    $highScoreTextBox = $displayable;
                    $highScoreTextBox->submitted = true;
                }
                $allbinaryGameCanvasRunnableInterface->setHighScoreSubmitted_1(true);
                $this->commandAction_2($gameCommandsFactory->CLOSE_AND_SHOW_GAME_CANVAS, $displayable);
            } else if ((\JR::same($command, $gameCommandsFactory->DISPLAY_ABOUT))) {
                $this->aboutCommandProcessor->process_3($this, $gameCommandsFactory->SET_MENU_DISPLAYABLE, $this->getAboutCanvas_0());
            } else if ((\JR::same($command, $gameCommandsFactory->OPEN_WEB_URL))) {
                $this->webCommandProcessor->process_3($this, $gameCommandsFactory->OPEN_WEB_URL, \javax\microedition\lcdui\NullCanvas::$NULL_CANVAS);
            } else if ((\JR::same($command, $gameCommandsFactory->TOGGLE_KEYBOARD))) {
                $virtualKeyboardEventHandler = \org\allbinary\input\event\VirtualKeyboardEventHandler::getInstance_0();
                $virtualKeyboardEventHandler->fireEvent_1($virtualKeyboardEventHandler->SHOW_EVENT);
            } else if (($this->tsUtil->compareTo_2($command->getLabel_0(), $gameCommandsFactory->TOGGLE_FULLSCREEN->getLabel_0()) == 0)) {
                $mainFeatureFactory = \org\allbinary\game\configuration\feature\MainFeatureFactory::getInstance_0();
                $isFullScreen = $this->features->isFeature_1($mainFeatureFactory->FULL_SCREEN);
                if ($isFullScreen) {
                    $this->features->removeDefault_1($mainFeatureFactory->FULL_SCREEN);
                } else {
                    $this->features->addDefault_1($mainFeatureFactory->FULL_SCREEN);
                }
                $this->updateFullScreen_0();
            }
        } catch (\Throwable $jxN104701) {
            $jcN104701 = \JR::caught($jxN104701);
            if (($jcN104701 instanceof \java\lang\Exception)) {
                $e = $jcN104701;
            $this->logUtil->put_4((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonStrings->EXCEPTION_LABEL)->append_1($command->getLabel_0())->toString_0(), $this, $this->midletStrings->COMMAND_ACTION, $e);
            if ((!\JR::same($command, \org\allbinary\game\commands\GameCommandsFactory::getInstance_0()->EXIT_COMMAND))) {
                $this->exitProgress_1(false);
            }
            } else {
                throw $jxN104701;
            }
        }
    }
    public function updateFullScreen_0() {
        $mainFeatureFactory = \org\allbinary\game\configuration\feature\MainFeatureFactory::getInstance_0();
        $isFullScreen = $this->features->isFeature_1($mainFeatureFactory->FULL_SCREEN);
        $displayable = $this->getDisplay_0()->getCurrent_0();
        if (($displayable instanceof \javax\microedition\lcdui\Canvas)) {
            $canvas = $displayable;
            $canvas->setFullScreenMode_1($isFullScreen);
        }
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function getInputMappingInstructionsCanvas_0() {
        return (new \org\allbinary\game\displayable\canvas\GameInputMappingInstructionsCanvas())->jinit_GameInputMappingInstructionsCanvas_2($this, $this->createGameLayerManager_0());
    }
    public function getInputMappingCanvas_0() {
        return (new \org\allbinary\game\displayable\canvas\GameInputMappingCanvas())->jinit_GameInputMappingCanvas_4($this->abeClientInformation, $this, $this->createGameLayerManager_0(), $this->getHelpPaintable_0());
    }
    public function getAboutCanvas_0() {
        return (new \org\allbinary\game\displayable\canvas\BasicPaintablesCanvas())->jinit_BasicPaintablesCanvas_4($this, \org\allbinary\graphics\displayable\CanvasStrings::getInstance_0()->ABOUT, $this->createGameLayerManager_0(), \org\allbinary\graphics\displayable\screen\AboutPaintableFactory::getInstance_0()->paintableArray);
    }
    public function getHelpPaintable_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function createHighScoresCanvas_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function startGameCanvasRunnableInterface_0() {
        $threadFactoryUtil = \org\allbinary\thread\ThreadFactoryUtil::getInstance_0();
        $this->thread = $threadFactoryUtil->getInstanceGameCanvasRunnable_1($this->allbinaryGameCanvasRunnableInterface);
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Thread Priority: ')->appendint_1($this->thread->getPriority_0())->toString_0(), $this, 'startGameCanvasRunnableInterface');
        $this->allbinaryGameCanvasRunnableInterface->setThread_1($this->thread);
        $threadFactoryUtil->start_1($this->thread);
    }
    public function stopGameCanvasRunnableInterface_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->gameStrings->STOP_GAME_CANVAS_RUNNABLE_INTERFACE);
        \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->removeAllListeners_0();
        \org\allbinary\graphics\color\ColorChangeEventHandler::getInstance_0()->removeAllListeners_0();
        \org\allbinary\game\displayable\canvas\GameEventHandlerUtil::removeAllListeners_0();
        $gameCanvasRunnableInterface = $this->allbinaryGameCanvasRunnableInterface;
        if ((!\JR::same($gameCanvasRunnableInterface, \org\allbinary\game\displayable\canvas\NullGameCanvasRunnable::$NULL_GAME_CANVAS_RUNNABLE))) {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Set Running False: ')->append_1($gameCanvasRunnableInterface->toString_0())->toString_0(), $this, $this->gameStrings->STOP_GAME_CANVAS_RUNNABLE_INTERFACE);
            $gameCanvasRunnableInterface->setRunning_1(false);
        } else {
            $this->logUtil->putF_3('StopGame - Could Not Stop', $this, $this->gameStrings->STOP_GAME_CANVAS_RUNNABLE_INTERFACE);
        }
        \org\allbinary\thread\ThreadUtil::getInstance_0()->join_1($this->thread);
        $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
        if ($this->features->isFeature_1(\org\allbinary\game\configuration\feature\MainFeatureFactory::getInstance_0()->LOAD_ALL)) {
            $progressCanvas->addNormalPortion_2(50, 'Stopped Game Runnable');
        } else {
            $progressCanvas->addNormalPortion_2(50, 'Stopped Main Runnable');
        }
        $this->logUtil->putF_3($this->commonStrings->END, $this, $this->gameStrings->STOP_GAME_CANVAS_RUNNABLE_INTERFACE);
    }
    public function getGameCanvasRunnableInterface_0() {
        return $this->allbinaryGameCanvasRunnableInterface;
    }
    public function setGameCanvasRunnableInterface_1($gameCanvasRunnableInterface) {
        $this->allbinaryGameCanvasRunnableInterface = $gameCanvasRunnableInterface;
    }
    public function createGameLayerManager_0() {
        $gameInfo = (new \org\allbinary\game\GameInfo())->jinit_GameInfo_5(\org\allbinary\game\GameTypeFactory::getInstance_0()->SINGLE_PLAYER, \org\allbinary\game\GameMode::$SERVER, \org\allbinary\game\PlayerTypesFactory::getInstance_0()->PLAYER_TYPE_ONE, 1, 1);
        return (new \org\allbinary\game\layer\AllBinaryGameLayerManager())->jinit_AllBinaryGameLayerManager_3($this->basicColorFactory->BLACK, $this->basicColorFactory->WHITE, $gameInfo);
    }
    public function getGameOptionsForm_0() {
        $layerManager = $this->createGameLayerManager_0();
        return \org\allbinary\game\configuration\GameOptionsFormFactory::getInstance_0()->init_4($this, 'Game Options', $layerManager->getBackgroundBasicColor_0(), $layerManager->getForegroundBasicColor_0());
    }
    public function save_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->SAVE);
        $hashtable = $this->getCurrentStateHashtable_0();
        \org\allbinary\game\configuration\persistance\GamePersistanceSingleton::getInstance_0()->save_2($this->abeClientInformation, $hashtable);
    }
    public function getCurrentStateHashtable_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'getCurrentStateHashtable');
        $hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        if ((!\JR::same($this->allbinaryGameCanvasRunnableInterface, \org\allbinary\game\displayable\canvas\NullGameCanvasRunnable::$NULL_GAME_CANVAS_RUNNABLE))) {
            $currentHashtable = $this->allbinaryGameCanvasRunnableInterface->getCurrentStateHashtable_0();
            $enumeration = $currentHashtable->keys_0();
            $key = null;
            while ($this->enumerationUtil->hasMoreElements_1($enumeration)) {
                $key = $this->enumerationUtil->nextElement_1($enumeration);
                $hashtable->put_2($key, $currentHashtable->get_1($key));
            }
        }
        return $hashtable;
    }
    public function setLoadGameForm_1($loadGameForm) {
        $this->loadGameForm = $loadGameForm;
    }
    public function getLoadGameForm_0() {
        return $this->loadGameForm;
    }
    public function setResized_1($resized) {
        $this->resized = $resized;
    }
    public function isResized_0() {
        return $this->resized;
    }
    public function isDemoLoading_0() {
        if ($this->startedBefore) {
            return false;
        }
        $displayable = $this->getDisplay_0()->getCurrent_0();
        if (($displayable instanceof \org\allbinary\game\displayable\canvas\DemoCanvas)) {
            $demoCanvas = $displayable;
            if ($demoCanvas->isDemoLoading_0()) {
                return true;
            }
        }
        return false;
    }
}

\org\allbinary\game\midlet\GameMidlet::jclinit();

