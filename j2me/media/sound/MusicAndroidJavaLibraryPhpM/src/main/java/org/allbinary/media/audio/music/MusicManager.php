<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio\music;

class MusicManager extends \java\lang\Object_ {
    public $PLAY = null;
    public $FOR = null;
    public $commonStrings = null;
    public $musicStrings = null;
    public $commonStateStrings = null;
    public $basicArrayListUtil = null;
    public $resourceUtil = null;
    public $androidServicesUtil = null;
    public $gameTickTimeDelayHelper = null;
    public $timeDelayHelper = null;
    public $timeDelayHelper2 = null;
    public $songList = null;
    public $currentSongSound = null;
    public $nextSongSound = null;
    public $leftVolume = 0;
    public $rightVolume = 0;
    public $musicServiceClass = null;
    public $currentIntent = null;
    public static $jci_MusicManager = false;

    public static function jclinit() {
        if (self::$jci_MusicManager) {
            return;
        }
        self::$jci_MusicManager = true;
    }

    public function initFields_MusicManager() {
        $this->PLAY = 'Play ';
        $this->FOR = ' for: ';
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->musicStrings = \org\allbinary\media\audio\music\MusicStrings::getInstance_0();
        $this->commonStateStrings = \org\allbinary\string\CommonStateStrings::getInstance_0();
        $this->basicArrayListUtil = \org\allbinary\util\BasicArrayListUtil::getInstance_0();
        $this->resourceUtil = \org\allbinary\data\resource\ResourceUtil::getInstance_0();
        $this->androidServicesUtil = \org\allbinary\android\AndroidServicesUtil::getInstance_0();
        $this->gameTickTimeDelayHelper = \org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0();
        $this->timeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(0);
        $this->timeDelayHelper2 = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(1200);
        $this->currentSongSound = \org\allbinary\media\audio\NoSound::getInstance_0();
        $this->nextSongSound = \org\allbinary\media\audio\NoSound::getInstance_0();
        $this->leftVolume = 100;
        $this->rightVolume = 100;
        return $this;
    }
    public function jinit_MusicManager_2($musicServiceClass, $songList) {
        $this->jinit_Object_0();
        $this->initFields_MusicManager();
        \org\allbinary\logic\communication\log\PreLogUtil::put_3((\JR::s($this->commonStateStrings->CONTEXT) . \JR::str($this->resourceUtil->getContext_0())), $this, $this->commonStrings->CONSTRUCTOR);
        $this->musicServiceClass = $musicServiceClass;
        $this->currentIntent = (new \android\content\Intent())->jinit_Intent_2($this->resourceUtil->getContext_0(), $musicServiceClass);
        $this->songList = $songList;
        return $this;
    }
    public function nextSong_3($nextSongSound, $leftVolume, $rightVolume) {
        if (($nextSongSound === null)) {
            $nextSongSound = \org\allbinary\media\audio\NoSound::getInstance_0();
        }
        $this->nextSongSound = $nextSongSound;
        $this->leftVolume = $leftVolume;
        $this->rightVolume = $rightVolume;
        $this->reset_0();
    }
    public function reset_0() {
        $this->timeDelayHelper->delay = 0;
    }
    public function process_0() {
        if (($this->songList->size_0() == 0)) {
            return;
        }
        if ($this->timeDelayHelper->isTime_1($this->gameTickTimeDelayHelper->startTime)) {
            $this->startNewSong_0();
            return;
        }
        if ($this->timeDelayHelper2->isTime_1($this->gameTickTimeDelayHelper->startTime)) {
            if ($this->androidServicesUtil->isServiceRunning_1($this->musicServiceClass->getName_0())) {
            } else {
                $this->startNewSong_0();
            }
        }
    }
    public function show_0() {
        $index = $this->songList->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $sound = $this->songList->get_1($index);
            $duration = $sound->getDuration_0();
            \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->PLAY)->append_1($sound->getResource_0())->append_1($this->FOR)->appendlong_1($duration)->toString_0(), $this, $this->commonStrings->PROCESS);
        }
    }
    public function startNewSong_0() {
        try {
            $this->resourceUtil->getContext_0()->stopService_1($this->currentIntent);
            if ((\JR::same($this->nextSongSound, \org\allbinary\media\audio\NoSound::getInstance_0()))) {
                $this->currentSongSound = $this->basicArrayListUtil->getRandom_1($this->songList);
            } else {
                $this->currentSongSound = $this->nextSongSound;
                $this->nextSongSound = \org\allbinary\media\audio\NoSound::getInstance_0();
            }
            $duration = \JR::d2l($this->currentSongSound->getDuration_0());
            \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->PLAY)->append_1($this->currentSongSound->getResource_0())->append_1($this->FOR)->appendlong_1($duration)->toString_0(), $this, $this->commonStrings->PROCESS);
            $this->timeDelayHelper->delay = \JR::i32($duration);
            $this->currentIntent->putExtra_2($this->musicStrings->SONG_EXTRA, \JV::intValue_0($this->resourceUtil->getResourceId_1($this->currentSongSound->getResource_0())));
            $this->currentIntent->putExtra_2($this->musicStrings->LEFT_VOLUME, $this->leftVolume);
            $this->currentIntent->putExtra_2($this->musicStrings->RIGHT_VOLUME, $this->rightVolume);
            $this->resourceUtil->getContext_0()->startService_1($this->currentIntent);
        } catch (\Throwable $jxN71697) {
            $jcN71697 = \JR::caught($jxN71697);
            if (($jcN71697 instanceof \java\lang\Exception)) {
                $e = $jcN71697;
            $resource = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
            if (($this->currentSongSound !== null)) {
                $resource = $this->currentSongSound->getResource_0();
            }
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4((\JR::s($this->commonStrings->EXCEPTION_LABEL) . \JR::s($resource)), $this, $this->commonStrings->PROCESS, $e);
            } else {
                throw $jxN71697;
            }
        }
    }
    public function stop_0() {
        $this->resourceUtil->getContext_0()->stopService_1($this->currentIntent);
    }
    public static function pause_2($activity, $musicServiceClass) {
        $commonStateStrings = \org\allbinary\string\CommonStateStrings::getInstance_0();
        $musicPauseIntent = (new \android\content\Intent())->jinit_Intent_2($activity, $musicServiceClass);
        $musicPauseIntent->putExtra_2($commonStateStrings->ON_START_COMMAND, 1);
        $activity->startService_1($musicPauseIntent);
    }
    public static function resume_2($activity, $musicServiceClass) {
        if (\org\allbinary\android\AndroidServicesUtil::getInstance_0()->isServiceRunning_1($musicServiceClass->getName_0())) {
            $commonStateStrings = \org\allbinary\string\CommonStateStrings::getInstance_0();
            $musicResumeIntent = (new \android\content\Intent())->jinit_Intent_2($activity, $musicServiceClass);
            $musicResumeIntent->putExtra_2($commonStateStrings->ON_START_COMMAND, 2);
            $activity->startService_1($musicResumeIntent);
        }
    }
}

\org\allbinary\media\audio\music\MusicManager::jclinit();

