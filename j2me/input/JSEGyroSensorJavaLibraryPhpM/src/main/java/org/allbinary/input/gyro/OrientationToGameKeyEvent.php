<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\gyro;

class OrientationToGameKeyEvent extends \java\lang\Object_ {
    public $allBinaryGyroSensor = null;
    public $MIN = 0;
    public static $jci_OrientationToGameKeyEvent = false;

    public static function jclinit() {
        if (self::$jci_OrientationToGameKeyEvent) {
            return;
        }
        self::$jci_OrientationToGameKeyEvent = true;
    }

    public function initFields_OrientationToGameKeyEvent() {
        $this->MIN = 15;
        return $this;
    }
    public function jinit_OrientationToGameKeyEvent_0() {
        $this->jinit_Object_0();
        $this->initFields_OrientationToGameKeyEvent();
        if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\SensorFeatureFactory::getInstance_0()->NO_ORIENTATION)) {
            $this->allBinaryGyroSensor = (new \org\allbinary\input\gyro\NoGyroSensor())->jinit_NoGyroSensor_0();
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Not Such Feature'));
        }
        return $this;
    }
    public function setAllBinaryGyroSensor_1($allBinaryGyroSensor) {
        $this->allBinaryGyroSensor = $allBinaryGyroSensor;
    }
    public function getAllBinaryGyroSensor_0() {
        return $this->allBinaryGyroSensor;
    }
    public function process_0() {
    }
    public function updateGameKeyEvents_4($orientation, $yaw, $pitch, $roll) {
    }
}

\org\allbinary\input\gyro\OrientationToGameKeyEvent::jclinit();

