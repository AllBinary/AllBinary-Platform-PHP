<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio\music;

class MusicService extends \org\allbinary\media\audio\music\BaseMusicService {
    public static $jci_MusicService = false;

    public static function jclinit() {
        if (self::$jci_MusicService) {
            return;
        }
        self::$jci_MusicService = true;
    }

    public function initFields_MusicService() {
        return $this;
    }

    public function jinit_MusicService_0() {
        $this->jinit_BaseMusicService_0();
        $this->initFields_MusicService();
        return $this;
    }
}

\org\allbinary\media\audio\music\MusicService::jclinit();

