<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio\music;

class BaseMusicService extends \android\app\Service {
    public $logUtil = null;
    public $commonStrings = null;
    public $commonStateStrings = null;
    public $ALREADY_PLAYING = null;
    public $WAITING_FOR_MUSIC_TO_END = null;
    public $player = null;
    public $songId = 0;
    public $leftVolume = 0;
    public $rightVolume = 0;
    public static $jci_BaseMusicService = false;

    public static function jclinit() {
        if (self::$jci_BaseMusicService) {
            return;
        }
        self::$jci_BaseMusicService = true;
    }

    public function initFields_BaseMusicService() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->commonStateStrings = \org\allbinary\string\CommonStateStrings::getInstance_0();
        $this->ALREADY_PLAYING = 'This is one song per music service';
        $this->WAITING_FOR_MUSIC_TO_END = 'Waiting for music to end';
        $this->player = \org\allbinary\android\NullAndroidCanvas::$NULL_MEDIA_PLAYER;
        $this->songId = -1;
        $this->leftVolume = -1;
        $this->rightVolume = -1;
        return $this;
    }

    public function jinit_BaseMusicService_0() {
        $this->jinit_Service_0();
        $this->initFields_BaseMusicService();
        return $this;
    }
    public function onBind_1($intent) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStateStrings->BIND);
        return null;
    }
    public function onCreate_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStateStrings->CREATE);
    }
    public function onDestroy_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStateStrings->DESTROY);
        if ((!\JR::same($this->player, \org\allbinary\android\NullAndroidCanvas::$NULL_MEDIA_PLAYER))) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStateStrings->PAUSE);
            $this->player->stop_0();
            $this->player->reset_0();
            $this->player->release_0();
        }
    }
    public function pause_0() {
        if ((!\JR::same($this->player, \org\allbinary\android\NullAndroidCanvas::$NULL_MEDIA_PLAYER))) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStateStrings->PAUSE);
            $this->player->pause_0();
        }
    }
    public function resume_0() {
        if (((!\JR::same($this->player, \org\allbinary\android\NullAndroidCanvas::$NULL_MEDIA_PLAYER)) && (!$this->player->isPlaying_0()))) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStateStrings->RESUME);
            $this->player->start_0();
        }
    }
    public function start_0() {
        $this->player = \android\media\MediaPlayer::create_2($this, $this->songId);
        $this->player->setVolume_2(\JR::f32(\JR::ddiv((\JR::f32($this->leftVolume)), \JR::f32(100.0))), \JR::f32(\JR::ddiv((\JR::f32($this->rightVolume)), \JR::f32(100.0))));
        $this->player->setLooping_1(false);
        $this->player->start_0();
    }
    public function onStart_2($intent, $startid) {
        $this->onStartCommandIntent_1($intent);
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStateStrings->START);
    }
    public function onStartCommand_3($intent, $flags, $startId) {
        $this->onStartCommandIntent_1($intent);
        return \android\app\Service::$START_STICKY;
    }
    public function onStartCommandIntent_1($intent) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStateStrings->ON_START_COMMAND);
        $musicStrings = \org\allbinary\media\audio\music\MusicStrings::getInstance_0();
        if (($intent !== null)) {
            $command = $intent->getIntExtra_2($this->commonStateStrings->ON_START_COMMAND, -1);
            $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->COMMAND_LABEL) . ($command)), $this, $this->commonStateStrings->ON_START_COMMAND);
            if (($command == 1)) {
                $this->pause_0();
                return;
            } else if (($command == 2)) {
                $this->resume_0();
                return;
            } else {
                $this->songId = $intent->getIntExtra_2($musicStrings->SONG_EXTRA, -1);
                $this->leftVolume = $intent->getIntExtra_2($musicStrings->LEFT_VOLUME, -1);
                $this->rightVolume = $intent->getIntExtra_2($musicStrings->RIGHT_VOLUME, -1);
            }
        } else {
            throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_1('Started service without intent'));
        }
        if (($this->songId != -1)) {
            \java\lang\System::gc_0();
            if (((!\JR::same($this->player, \org\allbinary\android\NullAndroidCanvas::$NULL_MEDIA_PLAYER)) && $this->player->isPlaying_0())) {
                $player = $this->player;
                $this->logUtil->putF_3($this->ALREADY_PLAYING, $this, $this->commonStateStrings->ON_START_COMMAND);
                $runnable = (new \org\allbinary\media\audio\music\BaseMusicService_MusicRunnable())->jinit_BaseMusicService_MusicRunnable_3($this, $player, $intent);
                $thread = (new \java\lang\Thread())->jinit_Thread_1($runnable);
                $thread->start_0();
                return;
            }
            $this->start_0();
        }
    }
}

class BaseMusicService_MusicRunnable extends \org\allbinary\thread\ARunnable {
    public $baseMusicService = null;
    public $player = null;
    public $intent = null;
    public static $jci_BaseMusicService_MusicRunnable = false;

    public static function jclinit() {
        if (self::$jci_BaseMusicService_MusicRunnable) {
            return;
        }
        self::$jci_BaseMusicService_MusicRunnable = true;
    }

    public function initFields_BaseMusicService_MusicRunnable() {
        return $this;
    }
        public function jinit_BaseMusicService_MusicRunnable_3($baseMusicService, $player, $intent) {
            $this->jinit_ARunnable_0();
            $this->initFields_BaseMusicService_MusicRunnable();
            $this->baseMusicService = $baseMusicService;
            $this->player = $player;
            $this->intent = $intent;
            return $this;
        }
        public function run_0() {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $commonStateStrings = \org\allbinary\string\CommonStateStrings::getInstance_0();
            try {
                while ($this->player->isPlaying_0()) {
                    $logUtil->putF_3($this->baseMusicService->WAITING_FOR_MUSIC_TO_END, $this, $commonStateStrings->ON_START_COMMAND);
                    \java\lang\Thread::sleep_1(1200);
                }
                $this->baseMusicService->onStartCommandIntent_1($this->intent);
            } catch (\Throwable $jxN73568) {
                $jcN73568 = \JR::caught($jxN73568);
                if (($jcN73568 instanceof \java\lang\Exception)) {
                    $e = $jcN73568;
                $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStateStrings->ON_START_COMMAND, $e);
                } else {
                    throw $jxN73568;
                }
            }
        }
}

\org\allbinary\media\audio\music\BaseMusicService::jclinit();
\org\allbinary\media\audio\music\BaseMusicService_MusicRunnable::jclinit();

