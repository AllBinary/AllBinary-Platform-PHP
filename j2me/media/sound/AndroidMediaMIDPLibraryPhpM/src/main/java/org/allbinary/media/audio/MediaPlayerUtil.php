<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class MediaPlayerUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_MediaPlayerUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MediaPlayerUtil) {
            return;
        }
        self::$jci_MediaPlayerUtil = true;
        self::$instance = (new \org\allbinary\media\audio\MediaPlayerUtil())->jinit_MediaPlayerUtil_0();
    }

    public function initFields_MediaPlayerUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_MediaPlayerUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_MediaPlayerUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function waitForMediaPlayer_1($mediaPlayer) {
        $MESSAGE = 'Not Stopped Waiting';
        $METHOD_NAME = 'wait';
        $index = 0;
        while (($mediaPlayer->isPlaying_0() && ($index < 50))) {
            $this->logUtil->putF_3($MESSAGE, $this, $METHOD_NAME);
            \java\lang\Thread::sleep_1(100);
            $index = \JR::i32($index + 1);
        }
    }
}

\org\allbinary\media\audio\MediaPlayerUtil::jclinit();

