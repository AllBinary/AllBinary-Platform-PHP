<?php
// Generated Code Do Not Modify
namespace org\allbinary\audio;

class AudioContentTypeDataFactory extends \java\lang\Object_ {
    public $MIME_AUDIO_TONE = null;
    public $MIME_AUDIO_AMR = null;
    public $MIME_AUDIO_AMR_WB = null;
    public $MIME_AUDIO_WAV = null;
    public $MIME_AUDIO_MIDI = null;
    public $MIME_AUDIO_SP_MIDI = null;
    public static $jci_AudioContentTypeDataFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AudioContentTypeDataFactory) {
            return;
        }
        self::$jci_AudioContentTypeDataFactory = true;
        self::$instance = (new \org\allbinary\audio\AudioContentTypeDataFactory())->jinit_AudioContentTypeDataFactory_0();
    }

    public function initFields_AudioContentTypeDataFactory() {
        $this->MIME_AUDIO_TONE = (new \org\allbinary\audio\AudioContentTypeData())->jinit_AudioContentTypeData_1('audio/x-tone-seq');
        $this->MIME_AUDIO_AMR = (new \org\allbinary\audio\AudioContentTypeData())->jinit_AudioContentTypeData_1('audio/amr');
        $this->MIME_AUDIO_AMR_WB = (new \org\allbinary\audio\AudioContentTypeData())->jinit_AudioContentTypeData_1('audio/amr-wb');
        $this->MIME_AUDIO_WAV = (new \org\allbinary\audio\AudioContentTypeData())->jinit_AudioContentTypeData_1('audio/x-wav');
        $this->MIME_AUDIO_MIDI = (new \org\allbinary\audio\AudioContentTypeData())->jinit_AudioContentTypeData_1('audio/midi');
        $this->MIME_AUDIO_SP_MIDI = (new \org\allbinary\audio\AudioContentTypeData())->jinit_AudioContentTypeData_1('audio/sp-midi');
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AudioContentTypeDataFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AudioContentTypeDataFactory();
        return $this;
    }
}

\org\allbinary\audio\AudioContentTypeDataFactory::jclinit();

