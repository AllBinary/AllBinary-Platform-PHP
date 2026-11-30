<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\magnetic\field;

class AllBinaryMagneticFieldSensor extends \org\allbinary\input\AllBinarySensor {
    public static $jci_AllBinaryMagneticFieldSensor = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryMagneticFieldSensor) {
            return;
        }
        self::$jci_AllBinaryMagneticFieldSensor = true;
    }

    public function initFields_AllBinaryMagneticFieldSensor() {
        return $this;
    }
    public function jinit_AllBinaryMagneticFieldSensor_0() {
        $this->jinit_AllBinarySensor_0();
        $this->initFields_AllBinaryMagneticFieldSensor();
        return $this;
    }
}

\org\allbinary\input\magnetic\field\AllBinaryMagneticFieldSensor::jclinit();

