<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class Sound extends \java\lang\Object_ implements \org\allbinary\media\audio\SoundInterface, \java\lang\Runnable {
    public $resource = null;
    public $player = null;
    public static $jci_Sound = false;

    public static function jclinit() {
        if (self::$jci_Sound) {
            return;
        }
        self::$jci_Sound = true;
    }

    public function initFields_Sound() {
        $this->player = \org\allbinary\media\audio\NoPlayer::$NO_PLAYER;
        return $this;
    }
    public function jinit_Sound_1($resource) {
        $this->jinit_Object_0();
        $this->initFields_Sound();
        $this->resource = $resource;
        return $this;
    }
    public function getResource_0() {
        return $this->resource;
    }
    public function getPlayerP_0() {
        return $this->player;
    }
    public function setPlayerP_1($player) {
        $this->player = $player;
    }
    public function init_0() {
    }
    public function getDuration_0() {
        return -1;
    }
    public function run_0() {
        try {
            $this->player->start_0();
        } catch (\Throwable $jxN70490) {
            $jcN70490 = \JR::caught($jxN70490);
            if (($jcN70490 instanceof \java\lang\Exception)) {
                $e = $jcN70490;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            \org\allbinary\logic\communication\log\PreLogUtil::put_3($commonStrings->EXCEPTION, $this, $commonStrings->RUN);
            } else {
                throw $jxN70490;
            }
        }
    }
}

\org\allbinary\media\audio\Sound::jclinit();

