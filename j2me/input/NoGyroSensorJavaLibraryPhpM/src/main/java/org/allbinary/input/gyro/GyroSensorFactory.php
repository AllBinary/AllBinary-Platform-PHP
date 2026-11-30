<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\gyro;

class GyroSensorFactory extends \java\lang\Object_ {
    public static $jci_GyroSensorFactory = false;
    public static $allBinaryGyroSensor = null;

    public static function jclinit() {
        if (self::$jci_GyroSensorFactory) {
            return;
        }
        self::$jci_GyroSensorFactory = true;
        self::$allBinaryGyroSensor = \org\allbinary\input\gyro\AllBinaryOrientationSensor::$NULL_ALLBINARY_ORIENTATION_SENSOR;
    }

    public function initFields_GyroSensorFactory() {
        return $this;
    }

    public function jinit_GyroSensorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GyroSensorFactory();
        return $this;
    }
    public static function init_0() {
        self::$allBinaryGyroSensor = (new \org\allbinary\input\gyro\NoGyroSensor())->jinit_NoGyroSensor_0();
    }
    public static function getInstance_0() {
        return self::$allBinaryGyroSensor;
    }
}

\org\allbinary\input\gyro\GyroSensorFactory::jclinit();

