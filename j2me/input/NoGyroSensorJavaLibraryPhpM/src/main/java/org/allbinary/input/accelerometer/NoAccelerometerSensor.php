<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\accelerometer;

class NoAccelerometerSensor extends \org\allbinary\input\gyro\AllBinaryOrientationSensor {
    public static $jci_NoAccelerometerSensor = false;

    public static function jclinit() {
        if (self::$jci_NoAccelerometerSensor) {
            return;
        }
        self::$jci_NoAccelerometerSensor = true;
    }

    public function initFields_NoAccelerometerSensor() {
        return $this;
    }
    public function jinit_NoAccelerometerSensor_0() {
        $this->jinit_AllBinaryOrientationSensor_0();
        $this->initFields_NoAccelerometerSensor();
        return $this;
    }
    public function getOrientation_0() {
        return \org\allbinary\logic\math\Orientation::$NONE;
    }
    public function onSensorChange_0() {
    }
}

\org\allbinary\input\accelerometer\NoAccelerometerSensor::jclinit();

