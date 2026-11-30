<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion;

class AnalogControllerConfigurationFactory extends \java\lang\Object_ {
    public $SCALE_FACTOR = 0;
    public $SCALE_VALUE = 0;
    public $available = false;
    public $analogControllerConfigurationEvent = null;
    public static $jci_AnalogControllerConfigurationFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AnalogControllerConfigurationFactory) {
            return;
        }
        self::$jci_AnalogControllerConfigurationFactory = true;
        self::$instance = (new \org\allbinary\android\input\motion\AnalogControllerConfigurationFactory())->jinit_AnalogControllerConfigurationFactory_0();
    }

    public function initFields_AnalogControllerConfigurationFactory() {
        $this->SCALE_FACTOR = \org\allbinary\logic\math\ScaleFactorFactory::getInstance_0()->DEFAULT_SCALE_FACTOR;
        $this->SCALE_VALUE = \org\allbinary\logic\math\ScaleFactorFactory::getInstance_0()->DEFAULT_SCALE_VALUE;
        $this->analogControllerConfigurationEvent = (new \org\allbinary\android\input\motion\event\AnalogControllerConfigurationEvent())->jinit_AnalogControllerConfigurationEvent_1($this);
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AnalogControllerConfigurationFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AnalogControllerConfigurationFactory();
        return $this;
    }
    public function isAvailable_0() {
        return $this->available;
    }
    public function setAvailable_1($available) {
        $this->available = $available;
        \org\allbinary\android\input\motion\event\AnalogControllerConfigurationEventHandler::getInstance_0()->fireEvent_1($this->analogControllerConfigurationEvent);
    }
}

\org\allbinary\android\input\motion\AnalogControllerConfigurationFactory::jclinit();

