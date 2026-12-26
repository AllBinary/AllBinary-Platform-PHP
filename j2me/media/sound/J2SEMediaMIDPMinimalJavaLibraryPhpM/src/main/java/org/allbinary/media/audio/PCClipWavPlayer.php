<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class PCClipWavPlayer extends \org\allbinary\media\audio\BasicPlayer implements \javax\sound\sampled\LineListener, \javax\microedition\media\control\RateControl {
    public $logUtil = null;
    public $clip = null;
    public $sourceFormat = null;
    public $samples = null;
    public $rate = 0;
    public $nextStartMicros = 0;
    public $request = 0;
    public static $jci_PCClipWavPlayer = false;
    public static $NORMAL_RATE = 100000;

    public static function jclinit() {
        if (self::$jci_PCClipWavPlayer) {
            return;
        }
        self::$jci_PCClipWavPlayer = true;
    }

    public function initFields_PCClipWavPlayer() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->clip = (new \org\allbinary\media\audio\NullClip())->jinit_NullClip_0();
        $this->sourceFormat = \org\allbinary\media\audio\NullAudioFormat::$NULL_AUDIO_FORMAT;
        $this->samples = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_BYTE_ARRAY;
        $this->rate = self::$NORMAL_RATE;
        return $this;
    }
    public function getMediaTime_0() {
        $position = $this->clip->getMicrosecondPosition_0();
        $duration = $this->clip->getMicrosecondLength_0();
        $offset = ((($this->getLoopCount_0() < 0) && ($duration > 0)) ? \JR::irem($position, $duration) : $position);
        return \java\lang\Math::round_1(\JR::ddiv((((float) ($offset)) * ((float) ($this->rate))), ((float) (self::$NORMAL_RATE))));
    }
    public function setMediaTime_1($micros) {
        $position = \java\lang\Math::max_2(0, \java\lang\Math::min_2(\java\lang\Math::round_1(\JR::ddiv((((float) ($micros)) * ((float) (self::$NORMAL_RATE))), ((float) ($this->rate)))), $this->clip->getMicrosecondLength_0()));
        $this->clip->setMicrosecondPosition_1($position);
        if ((!$this->clip->isRunning_0())) {
            $this->nextStartMicros = $position;
        }
        return $this->getMediaTime_0();
    }
    public function jinit_PCClipWavPlayer_1($inputStream) {
        $this->jinit_BasicPlayer_0();
        $this->initFields_PCClipWavPlayer();
        try {
            $audio = \javax\sound\sampled\AudioSystem::getAudioInputStream_1($inputStream); try {
            $this->sourceFormat = $audio->getFormat_0();
            $bytes = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            $buffer = \JR::newArray(8192, 0);
            $count = 0;
            while (((($count = $audio->read_1($buffer))) != -1)) {
                $bytes->write_3($buffer, 0, $count);
            }
            $this->samples = $bytes->toByteArray_0();
            $this->clip = $this->open_1(self::$NORMAL_RATE);
            } finally { if ($audio !== null) { $audio->close_0(); } }
        } catch (\Throwable $jxN84641) {
            $jcN84641 = \JR::caught($jxN84641);
            if (($jcN84641 instanceof \java\lang\Exception)) {
                $failure = $jcN84641;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $failure);
            } else {
                throw $jxN84641;
            }
        }
        return $this;
    }
    public function open_1($newRate) {
        $frequency = \JR::div(\JR::arith('MULTIPLY', $this->sourceFormat->getSampleRate_0(), $newRate), self::$NORMAL_RATE);
        $playback = (new \javax\sound\sampled\AudioFormat())->jinit_AudioFormat_7($this->sourceFormat->getEncoding_0(), $frequency, $this->sourceFormat->getSampleSizeInBits_0(), $this->sourceFormat->getChannels_0(), $this->sourceFormat->getFrameSize_0(), $frequency, $this->sourceFormat->isBigEndian_0());
        $raw = (new \javax\sound\sampled\AudioInputStream())->jinit_AudioInputStream_3((new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($this->samples), $playback, \JR::div(\count($this->samples), $playback->getFrameSize_0()));
        $output = ((($this->sourceFormat->getChannels_0() == 1) && ($this->sourceFormat->getSampleSizeInBits_0() == 16)) ? (new \javax\sound\sampled\AudioFormat())->jinit_AudioFormat_7($this->sourceFormat->getEncoding_0(), $this->sourceFormat->getSampleRate_0(), 16, 2, 4, $this->sourceFormat->getFrameRate_0(), $this->sourceFormat->isBigEndian_0()) : $this->sourceFormat);
        $opened = \javax\sound\sampled\AudioSystem::getClip_0();
        try {
            $stream = ((($newRate == self::$NORMAL_RATE) && ($output === $this->sourceFormat)) ? $raw : \javax\sound\sampled\AudioSystem::getAudioInputStream_2($output, $raw)); try {
            $opened->open_1($stream);
            if (\java\lang\Boolean::getBoolean_1('allbinary.test.mute')) {
                if ((!$opened->isControlSupported_1(\javax\sound\sampled\BooleanControl::$Type->MUTE))) {
                    throw \JR::t((new \java\lang\IllegalStateException())->jinit_IllegalStateException_1('The test requires a mute-capable mixer'));
                }
                ($opened->getControl_1(\javax\sound\sampled\BooleanControl::$Type->MUTE))->setValue_1(true);
            }
            $opened->addLineListener_1($this);
            return $opened;
            } finally { if ($stream !== null) { $stream->close_0(); } }
        } catch (\Throwable $jxN85865) {
            $jcN85865 = \JR::caught($jxN85865);
            if (($jcN85865 instanceof \java\lang\Exception)) {
                $failure = $jcN85865;
            $opened->close_0();
            throw \JR::t($failure);
            } else {
                throw $jxN85865;
            }
        }
    }
    public function getRate_0() {
        return $this->rate;
    }
    public function getMinRate_0() {
        return \JR::idiv(self::$NORMAL_RATE, 2);
    }
    public function getMaxRate_0() {
        return \JR::i32(self::$NORMAL_RATE * 4);
    }
    public function setRate_1($requested) {
        $next = \java\lang\Math::min_2($this->getMaxRate_0(), \java\lang\Math::max_2($this->getMinRate_0(), $requested));
        if ((($next == $this->rate) || (!$this->clip->isOpen_0()))) {
            return $this->rate;
        }
        try {
            $replacement = $this->open_1($next);
            $previous = $this->clip;
            $volume = $this->getVolume_0();
            $active = $previous->isRunning_0();
            $position = $this->getMediaTime_0();
            $previous->removeLineListener_1($this);
            $previous->stop_0();
            $this->clip = $replacement;
            $this->rate = $next;
            $previous->close_0();
            $this->setVolumeF_1(\java\lang\Math::min_2(\JR::f32(1.0), $volume));
            $this->setMediaTime_1($position);
            if ($active) {
                $this->nextStartMicros = 0;
                $replacement->loop_1($this->clipRepeatCount_0());
                $replacement->start_0();
            }
        } catch (\Throwable $jxN86788) {
            $jcN86788 = \JR::caught($jxN86788);
            if (($jcN86788 instanceof \java\lang\Exception)) {
                $failure = $jcN86788;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $failure);
            } else {
                throw $jxN86788;
            }
        }
        return $this->rate;
    }
    public function close_0() {
        $this->request = \JR::ladd($this->request, +1);
        $this->clip->removeLineListener_1($this);
        $this->clip->stop_0();
        $this->clip->close_0();
        $this->samples = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_BYTE_ARRAY;
        $this->setState_1(\javax\microedition\media\Player_jstatics::$CLOSED);
    }
    public function getContentType_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function start_0() {
        $this->setState_1(\javax\microedition\media\Player_jstatics::$STARTED);
        $token = \JR::preInc($this->request, +1, 'LONG');
        \org\allbinary\thread\MusicThreadPool::getInstance_0()->runTask_1((new \org\allbinary\media\audio\PCClipWavPlayer_PCClipWavPlayer_Anon_start_1())->jinit_PCClipWavPlayer_PCClipWavPlayer_Anon_start_1_2($token, $this));
    }
    public function clipRepeatCount_0() {
        $count = $this->getLoopCount_0();
        return (($count < 0) ? \javax\sound\sampled\Clip_jstatics::$LOOP_CONTINUOUSLY : \java\lang\Math::max_2(0, \JR::i32($count - 1)));
    }
    public function start2_1($token) {
        if ((($token != $this->request) || ($this->getState_0() == \javax\microedition\media\Player_jstatics::$CLOSED))) {
            return;
        }
        $this->clip->setMicrosecondPosition_1($this->nextStartMicros);
        $this->nextStartMicros = 0;
        $this->clip->loop_1($this->clipRepeatCount_0());
        $this->clip->start_0();
        parent::start_0();
    }
    public function stop_0() {
        $this->request = \JR::ladd($this->request, +1);
        $this->clip->stop_0();
        parent::stop_0();
    }
    public function getControl_1($controlType) {
        if ((\JS::equals_1('RateControl', $controlType) || \JS::equals_1('javax.microedition.media.control.RateControl', $controlType))) {
            return $this;
        }
        return (new \org\allbinary\media\audio\NullControl())->jinit_NullControl_0();
    }
    public function getControls_0() {
        return \JR::arr([$this]);
    }
    public function setVolume_2($leftVolume, $rightVolume) {
        $louder = \java\lang\Math::max_2($leftVolume, $rightVolume);
        $this->setVolumeF_1(\JR::f32(\JR::ddiv(\JR::f32($louder), \JR::f32(100.0))));
        if ($this->clip->isControlSupported_1(\javax\sound\sampled\FloatControl::$Type->BALANCE)) {
            $balance = $this->clip->getControl_1(\javax\sound\sampled\FloatControl::$Type->BALANCE);
            $balance->setValue_1((($louder == 0) ? 0 : \JR::f32(\JR::ddiv(\JR::f32((\JR::i32($rightVolume - $leftVolume))), \JR::f32($louder)))));
        }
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
        $gain = (($volume == 0.0) ? $masterGainFloatControl->getMinimum_0() : \JR::f32(\JR::f32(20.0) * \JR::f32(\java\lang\Math::log10_1($volume))));
        $masterGainFloatControl->setValue_1(\java\lang\Math::max_2($masterGainFloatControl->getMinimum_0(), \java\lang\Math::min_2($gain, $masterGainFloatControl->getMaximum_0())));
    }
    public function getDuration_0() {
        return \JR::ldiv($this->clip->getMicrosecondLength_0(), 1000);
    }
    public function update_1($event) {
        if (((!\JR::same($event->getLine_0(), $this->clip)) || ($this->getState_0() == \javax\microedition\media\Player_jstatics::$CLOSED))) {
            return;
        }
        if (\JV::equals_1($event->getType_0(), \javax\sound\sampled\LineEvent::$Type->STOP)) {
            if (($this->clip->isRunning_0() || ($this->clip->getFramePosition_0() < $this->clip->getFrameLength_0()))) {
                return;
            }
            $this->setState_1(\javax\microedition\media\Player_jstatics::$PREFETCHED);
            $size = $this->listenersList->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $listener = $this->listenersList->get_1($index);
                $listener->playerUpdate_3($this, \javax\microedition\media\PlayerListener_jstatics::$END_OF_MEDIA, null);
            }
        }
    }
}

class PCClipWavPlayer_PCClipWavPlayer_Anon_start_1 extends \org\allbinary\thread\ARunnable {
    public $token = 0;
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
        public function jinit_PCClipWavPlayer_PCClipWavPlayer_Anon_start_1_2($token, $jouter) {
            $this->jinit_ARunnable_0();
            $this->initFields_PCClipWavPlayer_PCClipWavPlayer_Anon_start_1();
            $this->token = $token;
            $this->jouter = $jouter;
            return $this;
        }
        public function run_0() {
            try {
                $this->jouter->start2_1($this->token);
            } catch (\Throwable $jxN90601) {
                $jcN90601 = \JR::caught($jxN90601);
                if (($jcN90601 instanceof \java\lang\Exception)) {
                    $e = $jcN90601;
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
                } else {
                    throw $jxN90601;
                }
            }
        }
}

\org\allbinary\media\audio\PCClipWavPlayer::jclinit();
\org\allbinary\media\audio\PCClipWavPlayer_PCClipWavPlayer_Anon_start_1::jclinit();

