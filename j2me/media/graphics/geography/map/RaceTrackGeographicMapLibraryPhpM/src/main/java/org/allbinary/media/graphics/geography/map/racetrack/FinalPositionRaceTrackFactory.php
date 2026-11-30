<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class FinalPositionRaceTrackFactory extends \java\lang\Object_ {
    public static $jci_FinalPositionRaceTrackFactory = false;
    public static $FIRST_POSITION = 1;
    public static $index = 0;

    public static function jclinit() {
        if (self::$jci_FinalPositionRaceTrackFactory) {
            return;
        }
        self::$jci_FinalPositionRaceTrackFactory = true;
        self::$index = self::$FIRST_POSITION;
    }

    public function initFields_FinalPositionRaceTrackFactory() {
        return $this;
    }
    public function jinit_FinalPositionRaceTrackFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_FinalPositionRaceTrackFactory();
        return $this;
    }
    public static function getInstance_0() {
        return \JR::postInc(self::$index, +1, 'INT');
    }
    public static function reset_0() {
        self::$index = self::$FIRST_POSITION;
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\FinalPositionRaceTrackFactory::jclinit();

