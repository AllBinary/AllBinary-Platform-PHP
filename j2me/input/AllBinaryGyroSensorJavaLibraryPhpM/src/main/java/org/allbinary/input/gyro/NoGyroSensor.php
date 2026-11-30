<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\gyro;

class NoGyroSensor extends \org\allbinary\input\gyro\AllBinaryOrientationSensor implements \org\allbinary\input\AllBinarySensorListener {
    public static $jci_NoGyroSensor = false;

    public static function jclinit() {
        if (self::$jci_NoGyroSensor) {
            return;
        }
        self::$jci_NoGyroSensor = true;
    }

    public function initFields_NoGyroSensor() {
        return $this;
    }
    public function jinit_NoGyroSensor_0() {
        $this->jinit_AllBinaryOrientationSensor_0();
        $this->initFields_NoGyroSensor();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        return $this;
    }
    public function getOrientation_0() {
        return \org\allbinary\logic\math\Orientation::$NONE;
    }
    public function onSensorChange_0() {
    }
}

\org\allbinary\input\gyro\NoGyroSensor::jclinit();

