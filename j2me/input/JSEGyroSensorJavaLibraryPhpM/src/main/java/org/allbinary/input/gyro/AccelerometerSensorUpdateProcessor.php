<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\gyro;

class AccelerometerSensorUpdateProcessor extends \org\allbinary\canvas\Processor {
    public static $jci_AccelerometerSensorUpdateProcessor = false;

    public static function jclinit() {
        if (self::$jci_AccelerometerSensorUpdateProcessor) {
            return;
        }
        self::$jci_AccelerometerSensorUpdateProcessor = true;
    }

    public function initFields_AccelerometerSensorUpdateProcessor() {
        return $this;
    }

    public function jinit_AccelerometerSensorUpdateProcessor_0() {
        $this->jinit_Processor_0();
        $this->initFields_AccelerometerSensorUpdateProcessor();
        return $this;
    }
    public function process_0() {
        $sensorFeatureFactory = \org\allbinary\game\configuration\feature\SensorFeatureFactory::getInstance_0();
        if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1($sensorFeatureFactory->ORIENTATION_SENSORS)) {
            \org\allbinary\input\accelerometer\AccelerometerSensorFactory::getInstance_0()->setCompleteMotionGestureInputEventListener_1((new \org\allbinary\game\input\motion\action\SingleKeyPressGameKeyFromMotionGestureEventListener())->jinit_SingleKeyPressGameKeyFromMotionGestureEventListener_0());
        } else if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1($sensorFeatureFactory->SIMULATED_ORIENTATION_SENSORS)) {
            \org\allbinary\input\accelerometer\AccelerometerSensorFactory::getInstance_0()->setCompleteMotionGestureInputEventListener_1((new \org\allbinary\game\input\motion\action\SingleKeyPressGameKeyFromMotionGestureEventListener())->jinit_SingleKeyPressGameKeyFromMotionGestureEventListener_0());
        } else if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1($sensorFeatureFactory->NO_ORIENTATION)) {
            \org\allbinary\input\accelerometer\AccelerometerSensorFactory::getInstance_0()->setCompleteMotionGestureInputEventListener_1(\org\allbinary\game\input\motion\action\NoCompleteMotionGestureInputEventListener::getInstance_0());
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Sensor Feature Not Set'));
        }
    }
}

\org\allbinary\input\gyro\AccelerometerSensorUpdateProcessor::jclinit();

