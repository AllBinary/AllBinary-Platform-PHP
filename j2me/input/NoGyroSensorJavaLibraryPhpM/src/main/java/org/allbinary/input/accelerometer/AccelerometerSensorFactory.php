<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\accelerometer;

class AccelerometerSensorFactory extends \java\lang\Object_ {
    public static $jci_AccelerometerSensorFactory = false;
    public static $allBinaryAccelerometerSensor = null;

    public static function jclinit() {
        if (self::$jci_AccelerometerSensorFactory) {
            return;
        }
        self::$jci_AccelerometerSensorFactory = true;
        self::$allBinaryAccelerometerSensor = \org\allbinary\input\gyro\AllBinaryOrientationSensor::$NULL_ALLBINARY_ORIENTATION_SENSOR;
    }

    public function initFields_AccelerometerSensorFactory() {
        return $this;
    }

    public function jinit_AccelerometerSensorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AccelerometerSensorFactory();
        return $this;
    }
    public static function init_0() {
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $sensorFeatureFactory = \org\allbinary\game\configuration\feature\SensorFeatureFactory::getInstance_0();
        if ($features->isFeature_1($sensorFeatureFactory->ORIENTATION_SENSORS)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Orientation Sensors'));
        } else if ($features->isFeature_1($sensorFeatureFactory->SIMULATED_ORIENTATION_SENSORS)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Simulation Sensors'));
        } else if ($features->isFeature_1($sensorFeatureFactory->NO_ORIENTATION)) {
            self::$allBinaryAccelerometerSensor = (new \org\allbinary\input\accelerometer\NoAccelerometerSensor())->jinit_NoAccelerometerSensor_0();
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Not Such SensorFeature'));
        }
    }
    public static function getInstance_0() {
        return self::$allBinaryAccelerometerSensor;
    }
}

\org\allbinary\input\accelerometer\AccelerometerSensorFactory::jclinit();

