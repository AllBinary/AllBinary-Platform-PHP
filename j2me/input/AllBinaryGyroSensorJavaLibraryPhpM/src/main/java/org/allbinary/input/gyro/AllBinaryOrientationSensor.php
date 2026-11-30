<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\gyro;

class AllBinaryOrientationSensor extends \org\allbinary\input\AllBinarySensor {
    public $sensorDataFloatArray = null;
    public $listener = null;
    public static $jci_AllBinaryOrientationSensor = false;
    public static $NULL_ALLBINARY_ORIENTATION_SENSOR = null;

    public static function jclinit() {
        if (self::$jci_AllBinaryOrientationSensor) {
            return;
        }
        self::$jci_AllBinaryOrientationSensor = true;
        self::$NULL_ALLBINARY_ORIENTATION_SENSOR = (new \org\allbinary\input\gyro\AllBinaryOrientationSensor())->jinit_AllBinaryOrientationSensor_0();
    }

    public function initFields_AllBinaryOrientationSensor() {
        $this->sensorDataFloatArray = \org\allbinary\logic\math\PrimitiveFloatUtil::getArrayInstance_0();
        $this->listener = \org\allbinary\game\input\motion\action\NoCompleteMotionGestureInputEventListener::getInstance_0();
        return $this;
    }
    public function setCompleteMotionGestureInputEventListener_1($completeMotionGestureInputEventListenerInterface) {
        $this->listener = $completeMotionGestureInputEventListenerInterface;
    }
    public function jinit_AllBinaryOrientationSensor_0() {
        $this->jinit_AllBinarySensor_0();
        $this->initFields_AllBinaryOrientationSensor();
        return $this;
    }
    public function getOrientation_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
}

\org\allbinary\input\gyro\AllBinaryOrientationSensor::jclinit();

