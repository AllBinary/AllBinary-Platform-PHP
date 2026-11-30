<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class SensorFeatureFactory extends \java\lang\Object_ {
    public $NO_ORIENTATION = null;
    public $ORIENTATION_SENSORS = null;
    public $SIMULATED_ORIENTATION_SENSORS = null;
    public $YAW = null;
    public $YAW_MINUS_RIGHT_PLUS_LEFT = null;
    public $YAW_MINUS_LEFT_PLUS_RIGHT = null;
    public $PITCH = null;
    public $ROLL = null;
    public static $jci_SensorFeatureFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SensorFeatureFactory) {
            return;
        }
        self::$jci_SensorFeatureFactory = true;
        self::$instance = (new \org\allbinary\game\configuration\feature\SensorFeatureFactory())->jinit_SensorFeatureFactory_0();
    }

    public function initFields_SensorFeatureFactory() {
        $this->NO_ORIENTATION = (new \org\allbinary\game\configuration\feature\SensorFeature())->jinit_SensorFeature_1('No Orientation');
        $this->ORIENTATION_SENSORS = (new \org\allbinary\game\configuration\feature\SensorFeature())->jinit_SensorFeature_1('Orientation Sensors');
        $this->SIMULATED_ORIENTATION_SENSORS = (new \org\allbinary\game\configuration\feature\SensorFeature())->jinit_SensorFeature_1('Simulated Orientation Sensors');
        $this->YAW = (new \org\allbinary\game\configuration\feature\SensorFeature())->jinit_SensorFeature_1('Yaw');
        $this->YAW_MINUS_RIGHT_PLUS_LEFT = (new \org\allbinary\game\configuration\feature\SensorFeature())->jinit_SensorFeature_1('Yaw -Right +Left');
        $this->YAW_MINUS_LEFT_PLUS_RIGHT = (new \org\allbinary\game\configuration\feature\SensorFeature())->jinit_SensorFeature_1('Yaw -Left +Right ');
        $this->PITCH = (new \org\allbinary\game\configuration\feature\SensorFeature())->jinit_SensorFeature_1('Pitch');
        $this->ROLL = (new \org\allbinary\game\configuration\feature\SensorFeature())->jinit_SensorFeature_1('Roll');
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_SensorFeatureFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SensorFeatureFactory();
        return $this;
    }
}

\org\allbinary\game\configuration\feature\SensorFeatureFactory::jclinit();

