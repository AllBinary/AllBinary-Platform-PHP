<?php
// Generated Code Do Not Modify
namespace org\allbinary\input;

class AllBinarySensorManager extends \java\lang\Object_ {
    public $ORIENTATION_SENSOR_INPUT = null;
    public $ORIENTATION_TYPE = null;
    public $list = null;
    public static $jci_AllBinarySensorManager = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AllBinarySensorManager) {
            return;
        }
        self::$jci_AllBinarySensorManager = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_AllBinarySensorManager() {
        $this->ORIENTATION_SENSOR_INPUT = 'Orientation Sensor Input';
        $this->ORIENTATION_TYPE = 'Orientation Type';
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\input\AllBinarySensorManager())->jinit_AllBinarySensorManager_0();
        }
        return self::$instance;
    }
    public function jinit_AllBinarySensorManager_0() {
        $this->jinit_Object_0();
        $this->initFields_AllBinarySensorManager();
        return $this;
    }
    public function init_0() {
    }
    public function getSensorNamesList_0() {
        return $this->list;
    }
    public function shutdown_0() {
    }
}

\org\allbinary\input\AllBinarySensorManager::jclinit();

