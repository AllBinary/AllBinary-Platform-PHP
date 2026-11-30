<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class PCClipWavPlayer extends \org\allbinary\media\audio\BasicPlayer implements \javax\sound\sampled\LineListener {
    public $logUtil = null;
    public $audioInputStream = null;
    public $clip = null;
    public static $jci_PCClipWavPlayer = false;

    public static function jclinit() {
        if (self::$jci_PCClipWavPlayer) {
            return;
        }
        self::$jci_PCClipWavPlayer = true;
    }

    public function initFields_PCClipWavPlayer() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PCClipWavPlayer_1($inputStream) {
        $this->jinit_BasicPlayer_0();
        $this->initFields_PCClipWavPlayer();
        $audioInputStream = (new \javax\sound\sampled\AudioInputStream())->jinit_AudioInputStream_3((new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1(\org\allbinary\logic\NullUtil::getInstance_0()->NULL_BYTE_ARRAY), \org\allbinary\media\audio\NullAudioFormat::$NULL_AUDIO_FORMAT, 0);
        $clip = (new \org\allbinary\media\audio\NullClip())->jinit_NullClip_0();
        try {
            $audioInputStream = \javax\sound\sampled\AudioSystem::getAudioInputStream_1($inputStream);
            $clip = $this->create_1($audioInputStream);
            if (($clip === null)) {
                $this->logUtil->put_4('Clip was null', $this, $this->commonStrings->CONSTRUCTOR, (new \java\lang\Exception())->jinit_Exception_0());
                throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
            }
        } catch (\Throwable $jxN83029) {
            $jcN83029 = \JR::caught($jxN83029);
            if (($jcN83029 instanceof \java\lang\Exception)) {
                $e = $jcN83029;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN83029;
            }
        }
        $this->audioInputStream = $audioInputStream;
        $this->clip = $clip;
        return $this;
    }
    public function close_0() {
        \org\allbinary\thread\MusicThreadPool::getInstance_0()->runTask_1((new \org\allbinary\media\audio\PCClipWavPlayer_PCClipWavPlayer_Anon_close_1())->jinit_PCClipWavPlayer_PCClipWavPlayer_Anon_close_1_1($this));
    }
    public function close2_0() {
        $this->clip->drain_0();
        $this->clip->flush_0();
        $this->clip->close_0();
    }
    public function getContentType_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function start_0() {
        \org\allbinary\thread\MusicThreadPool::getInstance_0()->runTask_1((new \org\allbinary\media\audio\PCClipWavPlayer_PCClipWavPlayer_Anon_start_1())->jinit_PCClipWavPlayer_PCClipWavPlayer_Anon_start_1_1($this));
    }
    public function start2_0() {
        $this->clip->setFramePosition_1(0);
        $this->clip->loop_1($this->getLoopCount_0());
        $this->clip->start_0();
        parent::start_0();
    }
    public function create_1($audioInputStream) {
        $clip = \javax\sound\sampled\AudioSystem::getClip_0();
        $clip->addLineListener_1($this);
        $clip->open_1($audioInputStream);
        return $clip;
    }
    public function stop_0() {
        \org\allbinary\thread\MusicThreadPool::getInstance_0()->runTask_1((new \org\allbinary\media\audio\PCClipWavPlayer_PCClipWavPlayer_Anon_stop_1())->jinit_PCClipWavPlayer_PCClipWavPlayer_Anon_stop_1_1($this));
    }
    public function stop2_0() {
        $this->clip->stop_0();
        parent::stop_0();
    }
    public function getControl_1($controlType) {
        return (new \org\allbinary\media\audio\NullControl())->jinit_NullControl_0();
    }
    public function getControls_0() {
        return \JR::newArray(0, null);
    }
    public function setVolume_2($leftVolume, $rightVolume) {
        $this->setVolumeF_1(\JR::f32(\JR::ddiv((\JR::f32($leftVolume)), \JR::f32(100.0))));
    }
    public function getVolume_0() {
        $masterGainFloatControl = $this->clip->getControl_1(\javax\sound\sampled\FloatControl::$Type->MASTER_GAIN);
        return \JR::f32(\java\lang\Math::pow_2(\JR::f32(10.0), \JR::ddiv($masterGainFloatControl->getValue_0(), \JR::f32(20.0))));
    }
    public function setVolumeF_1($volume) {
        if ((($volume < \JR::f32(0.0)) || ($volume > \JR::f32(1.0)))) {
            throw \JR::t((new \java\lang\IllegalArgumentException())->jinit_IllegalArgumentException_1(('Volume: ' . \JR::fstr($volume))));
        }
        $masterGainFloatControl = $this->clip->getControl_1(\javax\sound\sampled\FloatControl::$Type->MASTER_GAIN);
        $masterGainFloatControl->setValue_1(\JR::f32(\JR::f32(20.0) * \JR::f32(\java\lang\Math::log10_1($volume))));
    }
    public function getDuration_0() {
        return \JR::ldiv($this->clip->getMicrosecondLength_0(), 1000);
    }
    public function update_1($event) {
        if (\JV::equals_1($event->getType_0(), \javax\sound\sampled\LineEvent::$Type->STOP)) {
            $size = $this->listenersList->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $listener = $this->listenersList->get_1($size);
                $listener->playerUpdate_3($this, \javax\microedition\media\PlayerListener_jstatics::$END_OF_MEDIA, null);
            }
        }
    }
}

class PCClipWavPlayer_PCClipWavPlayer_Anon_close_1 extends \org\allbinary\thread\ARunnable {
    public $jouter = null;
    public static $jci_PCClipWavPlayer_PCClipWavPlayer_Anon_close_1 = false;

    public static function jclinit() {
        if (self::$jci_PCClipWavPlayer_PCClipWavPlayer_Anon_close_1) {
            return;
        }
        self::$jci_PCClipWavPlayer_PCClipWavPlayer_Anon_close_1 = true;
    }

    public function initFields_PCClipWavPlayer_PCClipWavPlayer_Anon_close_1() {
        return $this;
    }
        public function jinit_PCClipWavPlayer_PCClipWavPlayer_Anon_close_1_1($jouter) {
            $this->jinit_ARunnable_0();
            $this->initFields_PCClipWavPlayer_PCClipWavPlayer_Anon_close_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function run_0() {
            try {
                $this->jouter->close2_0();
            } catch (\Throwable $jxN85584) {
                $jcN85584 = \JR::caught($jxN85584);
                if (($jcN85584 instanceof \java\lang\Exception)) {
                    $e = $jcN85584;
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
                } else {
                    throw $jxN85584;
                }
            }
        }
}

class PCClipWavPlayer_PCClipWavPlayer_Anon_start_1 extends \org\allbinary\thread\ARunnable {
    public $jouter = null;
    public static $jci_PCClipWavPlayer_PCClipWavPlayer_Anon_start_1 = false;

    public static function jclinit() {
        if (self::$jci_PCClipWavPlayer_PCClipWavPlayer_Anon_start_1) {
            return;
        }
        self::$jci_PCClipWavPlayer_PCClipWavPlayer_Anon_start_1 = true;
    }

    public function initFields_PCClipWavPlayer_PCClipWavPlayer_Anon_start_1() {
        return $this;
    }
        public function jinit_PCClipWavPlayer_PCClipWavPlayer_Anon_start_1_1($jouter) {
            $this->jinit_ARunnable_0();
            $this->initFields_PCClipWavPlayer_PCClipWavPlayer_Anon_start_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function run_0() {
            try {
                $this->jouter->start2_0();
            } catch (\Throwable $jxN85858) {
                $jcN85858 = \JR::caught($jxN85858);
                if (($jcN85858 instanceof \java\lang\Exception)) {
                    $e = $jcN85858;
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
                } else {
                    throw $jxN85858;
                }
            }
        }
}

class PCClipWavPlayer_PCClipWavPlayer_Anon_stop_1 extends \org\allbinary\thread\ARunnable {
    public $jouter = null;
    public static $jci_PCClipWavPlayer_PCClipWavPlayer_Anon_stop_1 = false;

    public static function jclinit() {
        if (self::$jci_PCClipWavPlayer_PCClipWavPlayer_Anon_stop_1) {
            return;
        }
        self::$jci_PCClipWavPlayer_PCClipWavPlayer_Anon_stop_1 = true;
    }

    public function initFields_PCClipWavPlayer_PCClipWavPlayer_Anon_stop_1() {
        return $this;
    }
        public function jinit_PCClipWavPlayer_PCClipWavPlayer_Anon_stop_1_1($jouter) {
            $this->jinit_ARunnable_0();
            $this->initFields_PCClipWavPlayer_PCClipWavPlayer_Anon_stop_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function run_0() {
            try {
                $this->jouter->stop2_0();
            } catch (\Throwable $jxN86132) {
                $jcN86132 = \JR::caught($jxN86132);
                if (($jcN86132 instanceof \java\lang\Exception)) {
                    $e = $jcN86132;
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
                } else {
                    throw $jxN86132;
                }
            }
        }
}

\org\allbinary\media\audio\PCClipWavPlayer::jclinit();
\org\allbinary\media\audio\PCClipWavPlayer_PCClipWavPlayer_Anon_close_1::jclinit();
\org\allbinary\media\audio\PCClipWavPlayer_PCClipWavPlayer_Anon_start_1::jclinit();
\org\allbinary\media\audio\PCClipWavPlayer_PCClipWavPlayer_Anon_stop_1::jclinit();

