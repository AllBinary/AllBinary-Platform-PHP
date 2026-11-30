<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class AndroidMediaPlayerWrapper extends \org\allbinary\media\audio\BasicPlayer {
    public $logUtil = null;
    public $mediaPlayer = null;
    public static $jci_AndroidMediaPlayerWrapper = false;
    public static $NULL_ANDROID_MEDIA_PLAYER_WRAPPER = null;

    public static function jclinit() {
        if (self::$jci_AndroidMediaPlayerWrapper) {
            return;
        }
        self::$jci_AndroidMediaPlayerWrapper = true;
        self::$NULL_ANDROID_MEDIA_PLAYER_WRAPPER = \org\allbinary\media\audio\AndroidMediaPlayerWrapper::createPlayerWrapper_0();
    }

    public function initFields_AndroidMediaPlayerWrapper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->mediaPlayer = \org\allbinary\android\NullAndroidCanvas::$NULL_MEDIA_PLAYER;
        return $this;
    }
    public static function createPlayerWrapper_0() {
        try {
            return (new \org\allbinary\media\audio\AndroidMediaPlayerWrapper())->jinit_AndroidMediaPlayerWrapper_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        } catch (\Throwable $jxN73202) {
            $jcN73202 = \JR::caught($jxN73202);
            if (($jcN73202 instanceof \java\lang\Exception)) {
                $e = $jcN73202;
            throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
            } else {
                throw $jxN73202;
            }
        }
    }
    public function jinit_AndroidMediaPlayerWrapper_1($resource) {
        $this->jinit_BasicPlayer_0();
        $this->initFields_AndroidMediaPlayerWrapper();
        try {
            if ((\JR::same($resource, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING))) {
            } else {
                $resourceUtil = \org\allbinary\data\resource\ResourceUtil::getInstance_0();
                $mediaPlayer = \android\media\MediaPlayer::create_2($resourceUtil->getContext_0(), \JV::intValue_0($resourceUtil->getResourceId_1($resource)));
                if (($mediaPlayer === null)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Failed to create media player for: ')->append_1($resource)->append_1(' with id: ')->append_1(\JV::toString_0($resourceUtil->getResourceId_1($resource)))->toString_0()));
                }
                $this->setMediaPlayer_1($mediaPlayer);
                $this->mediaPlayer->setLooping_1(false);
            }
        } catch (\Throwable $jxN73492) {
            $jcN73492 = \JR::caught($jxN73492);
            if (($jcN73492 instanceof \java\lang\Exception)) {
                $e = $jcN73492;
            $this->logUtil->put_4((\JR::s($this->commonStrings->EXCEPTION_LABEL) . \JR::s($resource)), $this, $this->commonStrings->CONSTRUCTOR, $e);
            throw \JR::t($e);
            } else {
                throw $jxN73492;
            }
        }
        return $this;
    }
    public function setLoopCount_1($count) {
        parent::setLoopCount_1($count);
        if (((!\JR::same($this->mediaPlayer, \org\allbinary\android\NullAndroidCanvas::$NULL_MEDIA_PLAYER)) && ($this->mediaPlayer !== null))) {
            if (($count == 0)) {
                $this->mediaPlayer->setLooping_1(false);
            } else {
            }
        }
    }
    public function addPlayerListener_1($playerListener) {
        parent::addPlayerListener_1($playerListener);
    }
    public function removePlayerListener_1($playerListener) {
        parent::removePlayerListener_1($playerListener);
    }
    public function getState_0() {
        if ($this->mediaPlayer->isPlaying_0()) {
            return \javax\microedition\media\Player_jstatics::$STARTED;
        } else {
            return \javax\microedition\media\Player_jstatics::$PREFETCHED;
        }
    }
    public function close_0() {
        try {
            $this->mediaPlayer->release_0();
            $this->mediaPlayer = \org\allbinary\android\NullAndroidCanvas::$NULL_MEDIA_PLAYER;
        } catch (\Throwable $jxN74614) {
            $jcN74614 = \JR::caught($jxN74614);
            if (($jcN74614 instanceof \java\lang\Exception)) {
                $e = $jcN74614;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CLOSE, $e);
            } else {
                throw $jxN74614;
            }
        }
    }
    public function start_0() {
        try {
            if ($this->mediaPlayer->isPlaying_0()) {
                $this->mediaPlayer->pause_0();
                $this->mediaPlayer->seekTo_1(0);
            }
            $this->mediaPlayer->start_0();
            parent::start_0();
        } catch (\Throwable $jxN74827) {
            $jcN74827 = \JR::caught($jxN74827);
            if (($jcN74827 instanceof \java\lang\Exception)) {
                $e = $jcN74827;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->START_METHOD_NAME, $e);
            } else {
                throw $jxN74827;
            }
        }
    }
    public function stop_0() {
        try {
            $this->mediaPlayer->stop_0();
            $this->mediaPlayer->prepare_0();
            parent::stop_0();
        } catch (\Throwable $jxN75125) {
            $jcN75125 = \JR::caught($jxN75125);
            if (($jcN75125 instanceof \java\lang\Exception)) {
                $e = $jcN75125;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'stop', $e);
            } else {
                throw $jxN75125;
            }
        }
    }
    public function update_1($event) {
        $this->logUtil->putF_3(('LineEvent: ' . \JR::s($event)), $this, $this->commonStrings->UPDATE);
        $size = $this->listenersList->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $listener = $this->listenersList->objectArray[$index];
            $listener->playerUpdate_3($this, $event, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT);
        }
    }
    public function setVolume_2($leftVolume, $rightVolume) {
        $this->mediaPlayer->setVolume_2(\JR::f32(\JR::ddiv((\JR::f32($leftVolume)), \JR::f32(100.0))), \JR::f32(\JR::ddiv((\JR::f32($rightVolume)), \JR::f32(100.0))));
    }
    public function getDuration_0() {
        return \JR::d2l($this->mediaPlayer->getDuration_0());
    }
    public function setMediaPlayer_1($mediaPlayer) {
        $this->mediaPlayer = $mediaPlayer;
    }
    public function getMediaPlayer_0() {
        return $this->mediaPlayer;
    }
}

\org\allbinary\media\audio\AndroidMediaPlayerWrapper::jclinit();

