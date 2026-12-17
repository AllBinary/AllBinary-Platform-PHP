<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio\music;

class MusicManager extends \java\lang\Object_ {
    public $commonStrings = null;
    public $commonSeps = null;
    public $basicArrayListUtil = null;
    public $gameTickTimeDelayHelper = null;
    public $playerStateUtil = null;
    public $timeDelayHelper = null;
    public $playerListener = null;
    public $PLAY = null;
    public $SONG = null;
    public $NEXT_SONG = null;
    public $STOPPING = null;
    public $ENDING = null;
    public $WAITING_FOR_MEDIA_TO_END = null;
    public $ALREADY_PLAYING = null;
    public $ALREADY_ENDED = null;
    public $songList = null;
    public $currentSongSound = null;
    public $nextSongSound = null;
    public $reset = false;
    public $noDuration = false;
    public $stopped = false;
    public static $jci_MusicManager = false;

    public static function jclinit() {
        if (self::$jci_MusicManager) {
            return;
        }
        self::$jci_MusicManager = true;
    }

    public function initFields_MusicManager() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->basicArrayListUtil = \org\allbinary\util\BasicArrayListUtil::getInstance_0();
        $this->gameTickTimeDelayHelper = \org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0();
        $this->playerStateUtil = \org\allbinary\media\audio\PlayerStateUtil::getInstance_0();
        $this->timeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(0);
        $this->playerListener = (new \org\allbinary\media\audio\music\MusicManager_MusicManagerPlayerListener())->jinit_MusicManager_MusicManagerPlayerListener_1($this, $this);
        $this->PLAY = 'Play ';
        $this->SONG = ' for: ';
        $this->NEXT_SONG = (\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->NEXT) . ' Song: ');
        $this->STOPPING = 'Stopping Current Song: ';
        $this->ENDING = 'Ending Current Song: ';
        $this->WAITING_FOR_MEDIA_TO_END = 'Waiting for media to end';
        $this->ALREADY_PLAYING = 'Already Playing: ';
        $this->ALREADY_ENDED = 'Last Song already ended: ';
        $this->currentSongSound = \org\allbinary\media\audio\NoSound::getInstance_0();
        $this->nextSongSound = \org\allbinary\media\audio\NoSound::getInstance_0();
        $this->stopped = true;
        return $this;
    }
    public function jinit_MusicManager_2($musicServiceClass, $songList) {
        $this->jinit_Object_0();
        $this->initFields_MusicManager();
        $this->songList = $songList;
        return $this;
    }
    public function startNewSong_0() {
        if ((\JR::same($this->nextSongSound, \org\allbinary\media\audio\NoSound::getInstance_0()))) {
            $randomSongSound = $this->basicArrayListUtil->getRandom_1($this->songList);
            $this->nextSong_3($randomSongSound, 0, 0);
        }
        $this->process_0();
    }
    public function nextSong_3($nextSongSound, $leftVolume, $rightVolume) {
        \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->NEXT_SONG)->append_1($nextSongSound->getResource_0())->toString_0(), $this, $this->commonStrings->PROCESS);
        $this->nextSongSound = $nextSongSound;
        $this->reset_0();
        $this->stopped = false;
    }
    public function reset_0() {
        $this->reset = true;
    }
    public function process_0() {
        try {
            if ($this->stopped) {
                return;
            }
            if (($this->songList->size_0() == 0)) {
                return;
            }
            if (((($this->timeDelayHelper->isTime_1($this->gameTickTimeDelayHelper->startTime) && (!$this->noDuration))) || $this->reset)) {
                $this->reset = false;
                $this->noDuration = false;
                $endingCurrentSongSound = $this->currentSongSound;
                $nextSongSound = $this->nextSongSound;
                $this->nextSongSound = \org\allbinary\media\audio\NoSound::getInstance_0();
                if ((\JR::same($nextSongSound, \org\allbinary\media\audio\NoSound::getInstance_0()))) {
                    $this->currentSongSound = \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getRandom_1($this->songList);
                } else {
                    $this->currentSongSound = $nextSongSound;
                }
                $startingCurrentSongSound = $this->currentSongSound;
                $duration = \JR::d2l($this->currentSongSound->getDuration_0());
                $this->timeDelayHelper->delay = \JR::i32($duration);
                if (($duration <= 0)) {
                    $NO_DURATION_FOR = 'No Duration for: ';
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($NO_DURATION_FOR)->append_1($this->currentSongSound->getResource_0())->toString_0(), $this, $this->commonStrings->PROCESS);
                    $this->currentSongSound->getPlayerP_0()->addPlayerListener_1($this->playerListener);
                    $this->noDuration = true;
                }
                if ((!\JR::same($endingCurrentSongSound, \org\allbinary\media\audio\NoSound::getInstance_0()))) {
                    if ((($endingCurrentSongSound === $startingCurrentSongSound) && ($endingCurrentSongSound->getPlayerP_0()->getState_0() == \javax\microedition\media\Player_jstatics::$STARTED))) {
                        \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->ALREADY_PLAYING)->append_1($endingCurrentSongSound->getResource_0())->toString_0(), $this, $this->commonStrings->PROCESS);
                        \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->STOPPING)->append_1($endingCurrentSongSound->getResource_0())->append_1($this->SONG)->appendlong_1($duration)->toString_0(), $this, $this->commonStrings->PROCESS);
                        $endingCurrentSongSound->getPlayerP_0()->stop_0();
                        $this->waitForStateChange_2($endingCurrentSongSound, $startingCurrentSongSound);
                    } else {
                        if (($endingCurrentSongSound->getPlayerP_0()->getState_0() == \javax\microedition\media\Player_jstatics::$STARTED)) {
                            \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->STOPPING)->append_1($endingCurrentSongSound->getResource_0())->append_1($this->SONG)->appendlong_1($duration)->toString_0(), $this, $this->commonStrings->PROCESS);
                            $endingCurrentSongSound->getPlayerP_0()->stop_0();
                            $this->waitForStateChange_2($endingCurrentSongSound, $startingCurrentSongSound);
                        } else {
                            \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->ALREADY_ENDED)->append_1($this->PLAY)->append_1($startingCurrentSongSound->getResource_0())->toString_0(), $this, $this->commonStrings->PROCESS);
                            if (\org\allbinary\AvianUtil::isAvian_0()) {
                                $endingCurrentSongSound->getPlayerP_0()->stop_0();
                                $startingCurrentSongSound->getPlayerP_0()->stop_0();
                            }
                            $startingCurrentSongSound->getPlayerP_0()->start_0();
                        }
                    }
                } else {
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->PLAY)->append_1($this->currentSongSound->getResource_0())->append_1($this->SONG)->appendlong_1($duration)->toString_0(), $this, $this->commonStrings->PROCESS);
                    $this->currentSongSound->getPlayerP_0()->start_0();
                }
            }
        } catch (\Throwable $jxN75673) {
            $jcN75673 = \JR::caught($jxN75673);
            if (($jcN75673 instanceof \java\lang\Exception)) {
                $e = $jcN75673;
            $resource = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
            if ((!\JR::same($this->currentSongSound, \org\allbinary\media\audio\NoSound::getInstance_0()))) {
                $resource = $this->currentSongSound->getResource_0();
            }
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4((\JR::s($this->commonStrings->EXCEPTION_LABEL) . \JR::s($resource)), $this, $this->commonStrings->PROCESS, $e);
            } else {
                throw $jxN75673;
            }
        }
    }
    public function waitForStateChange_2($endingCurrentSongSound, $startingCurrentSongSound) {
        while (($endingCurrentSongSound->getPlayerP_0()->getState_0() == \javax\microedition\media\Player_jstatics::$STARTED)) {
            \org\allbinary\logic\communication\log\PreLogUtil::put_3($this->WAITING_FOR_MEDIA_TO_END, $this, $this->commonStrings->PROCESS);
            \java\lang\Thread::sleep_1(100);
        }
        \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->playerStateUtil->convert_1($endingCurrentSongSound->getPlayerP_0()->getState_0()))->append_1($this->commonSeps->SPACE)->append_1($this->PLAY)->append_1($startingCurrentSongSound->getResource_0())->toString_0(), $this, $this->commonStrings->PROCESS);
        $startingCurrentSongSound->getPlayerP_0()->start_0();
    }
    public function stop_0() {
        try {
            $currentSongSound = $this->currentSongSound;
            if ((!\JR::same($currentSongSound, \org\allbinary\media\audio\NoSound::getInstance_0()))) {
                $this->stopped = true;
                \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->ENDING)->append_1($currentSongSound->getResource_0())->toString_0(), $this, $this->commonStrings->PROCESS);
                $currentSongSound->getPlayerP_0()->stop_0();
            }
            $this->timeDelayHelper->setStartTime_1(0);
            \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonStrings->END)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($currentSongSound))->toString_0(), $this, $this->commonStrings->END);
        } catch (\Throwable $jxN78502) {
            $jcN78502 = \JR::caught($jxN78502);
            if (($jcN78502 instanceof \java\lang\Exception)) {
                $e = $jcN78502;
            $resource = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
            if ((!\JR::same($this->currentSongSound, \org\allbinary\media\audio\NoSound::getInstance_0()))) {
                $resource = $this->currentSongSound->getResource_0();
            }
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4((\JR::s($this->commonStrings->EXCEPTION_LABEL) . \JR::s($resource)), $this, $this->commonStrings->END, $e);
            } else {
                throw $jxN78502;
            }
        }
    }
}

class MusicManager_MusicManagerPlayerListener extends \java\lang\Object_ implements \javax\microedition\media\PlayerListener {
    public $jouter = null;
    public $musicManager = null;
    public static $jci_MusicManager_MusicManagerPlayerListener = false;

    public static function jclinit() {
        if (self::$jci_MusicManager_MusicManagerPlayerListener) {
            return;
        }
        self::$jci_MusicManager_MusicManagerPlayerListener = true;
    }

    public function initFields_MusicManager_MusicManagerPlayerListener() {
        return $this;
    }
        public function jinit_MusicManager_MusicManagerPlayerListener_1($jouter, $musicManager) {
            $this->jouter = $jouter;
            $this->jinit_Object_0();
            $this->initFields_MusicManager_MusicManagerPlayerListener();
            $this->musicManager = $musicManager;
            return $this;
        }
        public function playerUpdate_3($player, $event, $eventData) {
            \org\allbinary\logic\communication\log\PreLogUtil::put_3($event, $this, $this->musicManager->commonStrings->PROCESS);
            if ((((\JR::same($event, \javax\microedition\media\PlayerListener_jstatics::$END_OF_MEDIA)) || (\JR::same($event, \javax\microedition\media\PlayerListener_jstatics::$STOPPED))) || (\JR::same($event, \javax\microedition\media\PlayerListener_jstatics::$CLOSED)))) {
                $this->musicManager->reset_0();
            }
        }
}

\org\allbinary\media\audio\music\MusicManager::jclinit();
\org\allbinary\media\audio\music\MusicManager_MusicManagerPlayerListener::jclinit();

