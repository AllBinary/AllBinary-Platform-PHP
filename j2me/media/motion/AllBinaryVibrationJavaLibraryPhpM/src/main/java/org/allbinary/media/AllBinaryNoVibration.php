<?php
// Generated Code Do Not Modify
namespace org\allbinary\media;

class AllBinaryNoVibration extends \org\allbinary\media\AllBinaryVibrationME {
    public static $jci_AllBinaryNoVibration = false;
    public static $NO_VIBRATION = null;

    public static function jclinit() {
        if (self::$jci_AllBinaryNoVibration) {
            return;
        }
        self::$jci_AllBinaryNoVibration = true;
        self::$NO_VIBRATION = (new \org\allbinary\media\AllBinaryNoVibration())->jinit_AllBinaryNoVibration_0();
    }

    public function initFields_AllBinaryNoVibration() {
        return $this;
    }

    public function jinit_AllBinaryNoVibration_0() {
        $this->jinit_AllBinaryVibrationME_0();
        $this->initFields_AllBinaryNoVibration();
        return $this;
    }
    public function vibrate_3($duration, $type, $volume) {
    }
}

\org\allbinary\media\AllBinaryNoVibration::jclinit();

