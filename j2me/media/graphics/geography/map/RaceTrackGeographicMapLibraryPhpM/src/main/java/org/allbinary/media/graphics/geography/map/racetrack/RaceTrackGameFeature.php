<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class RaceTrackGameFeature extends \org\allbinary\game\configuration\feature\GameFeature {
    public static $jci_RaceTrackGameFeature = false;
    public static $MINI_MAP = null;
    public static $AUTO_FINISH_AI = null;

    public static function jclinit() {
        if (self::$jci_RaceTrackGameFeature) {
            return;
        }
        self::$jci_RaceTrackGameFeature = true;
        self::$MINI_MAP = (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGameFeature())->jinit_RaceTrackGameFeature_1('Mini Map');
        self::$AUTO_FINISH_AI = (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGameFeature())->jinit_RaceTrackGameFeature_1('Auto Finish AI');
    }

    public function initFields_RaceTrackGameFeature() {
        return $this;
    }
    public function jinit_RaceTrackGameFeature_1($name) {
        $this->jinit_GameFeature_1($name);
        $this->initFields_RaceTrackGameFeature();
        return $this;
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGameFeature::jclinit();

