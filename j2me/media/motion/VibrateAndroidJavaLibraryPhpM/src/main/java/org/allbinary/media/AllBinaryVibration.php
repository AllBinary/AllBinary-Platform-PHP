<?php
// Generated Code Do Not Modify
namespace org\allbinary\media;

class AllBinaryVibration extends \org\allbinary\media\AllBinaryVibrationME {
    public $vibrator = null;
    public static $jci_AllBinaryVibration = false;
    public static $VIBRATION = null;

    public static function jclinit() {
        if (self::$jci_AllBinaryVibration) {
            return;
        }
        self::$jci_AllBinaryVibration = true;
        self::$VIBRATION = \org\allbinary\media\AllBinaryNoVibration::$NO_VIBRATION;
    }

    public function initFields_AllBinaryVibration() {
        $this->vibrator = \org\allbinary\data\resource\ResourceUtil::getInstance_0()->getContext_0()->getSystemService_1(\android\content\Context::$VIBRATOR_SERVICE);
        return $this;
    }
    public function jinit_AllBinaryVibration_0() {
        $this->jinit_AllBinaryVibrationME_0();
        $this->initFields_AllBinaryVibration();
        return $this;
    }
    public static function getInstance_0() {
        return self::$VIBRATION;
    }
    public static function init_0() {
        if ((\JV::intValue_0(\org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0()->VIBRATION->getValue_0()) == 0)) {
            self::$VIBRATION = \org\allbinary\media\AllBinaryNoVibration::$NO_VIBRATION;
        } else {
            self::$VIBRATION = (new \org\allbinary\media\AllBinaryVibration())->jinit_AllBinaryVibration_0();
        }
    }
    public function vibrate_3($duration, $type, $volume) {
        $this->vibrator->vibrate_1($duration);
    }
}

\org\allbinary\media\AllBinaryVibration::jclinit();

