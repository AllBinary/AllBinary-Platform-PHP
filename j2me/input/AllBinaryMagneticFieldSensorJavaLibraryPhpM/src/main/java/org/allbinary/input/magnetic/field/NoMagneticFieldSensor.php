<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\magnetic\field;

class NoMagneticFieldSensor extends \org\allbinary\input\magnetic\field\AllBinaryMagneticFieldSensor implements \org\allbinary\input\AllBinarySensorListener {
    public static $jci_NoMagneticFieldSensor = false;

    public static function jclinit() {
        if (self::$jci_NoMagneticFieldSensor) {
            return;
        }
        self::$jci_NoMagneticFieldSensor = true;
    }

    public function initFields_NoMagneticFieldSensor() {
        return $this;
    }

    public function jinit_NoMagneticFieldSensor_0() {
        $this->jinit_AllBinaryMagneticFieldSensor_0();
        $this->initFields_NoMagneticFieldSensor();
        return $this;
    }
    public function getOrientation_0() {
        return \org\allbinary\logic\math\Orientation::$NONE;
    }
    public function onSensorChange_0() {
    }
}

\org\allbinary\input\magnetic\field\NoMagneticFieldSensor::jclinit();

