<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\gyro;

class SingleSensorGameUpdateProcessor extends \org\allbinary\input\gyro\SensorGameUpdateProcessor {
    public static $jci_SingleSensorGameUpdateProcessor = false;

    public static function jclinit() {
        if (self::$jci_SingleSensorGameUpdateProcessor) {
            return;
        }
        self::$jci_SingleSensorGameUpdateProcessor = true;
    }

    public function initFields_SingleSensorGameUpdateProcessor() {
        return $this;
    }

    public function jinit_SingleSensorGameUpdateProcessor_0() {
        $this->jinit_SensorGameUpdateProcessor_0();
        $this->initFields_SingleSensorGameUpdateProcessor();
        return $this;
    }
    public function process_1($anyType) {
    }
    public function sendNotifications_1($anyType) {
    }
}

\org\allbinary\input\gyro\SingleSensorGameUpdateProcessor::jclinit();

