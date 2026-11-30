<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\gyro;

class SensorGameUpdateProcessor extends \java\lang\Object_ {
    public $inputSensor = null;
    public static $jci_SensorGameUpdateProcessor = false;

    public static function jclinit() {
        if (self::$jci_SensorGameUpdateProcessor) {
            return;
        }
        self::$jci_SensorGameUpdateProcessor = true;
    }

    public function initFields_SensorGameUpdateProcessor() {
        return $this;
    }

    public function jinit_SensorGameUpdateProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_SensorGameUpdateProcessor();
        return $this;
    }
    public function setInputSensor_1($inputSensor) {
        $this->inputSensor = $inputSensor;
    }
    public function getInputSensor_0() {
        return $this->inputSensor;
    }
    public function process_1($anyType) {
    }
    public function sendNotifications_1($anyType) {
    }
    public function isAnySensor_0() {
        if ((\JR::same($this->inputSensor, \org\allbinary\input\NoAllBinarySensor::getInstance_0()))) {
            return false;
        } else {
            return true;
        }
    }
    public function setNoSensors_0() {
        \org\allbinary\input\gyro\GyroSensorFactory::getInstance_0()->setCompleteMotionGestureInputEventListener_1(\org\allbinary\game\input\motion\action\NoCompleteMotionGestureInputEventListener::getInstance_0());
        \org\allbinary\input\accelerometer\AccelerometerSensorFactory::getInstance_0()->setCompleteMotionGestureInputEventListener_1(\org\allbinary\game\input\motion\action\NoCompleteMotionGestureInputEventListener::getInstance_0());
        $this->setInputSensor_1(\org\allbinary\input\NoAllBinarySensor::getInstance_0());
    }
}

\org\allbinary\input\gyro\SensorGameUpdateProcessor::jclinit();

