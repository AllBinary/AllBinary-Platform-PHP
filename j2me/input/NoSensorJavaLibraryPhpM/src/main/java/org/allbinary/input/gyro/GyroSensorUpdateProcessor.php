<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\gyro;

class GyroSensorUpdateProcessor extends \org\allbinary\canvas\Processor {
    public static $jci_GyroSensorUpdateProcessor = false;

    public static function jclinit() {
        if (self::$jci_GyroSensorUpdateProcessor) {
            return;
        }
        self::$jci_GyroSensorUpdateProcessor = true;
    }

    public function initFields_GyroSensorUpdateProcessor() {
        return $this;
    }

    public function jinit_GyroSensorUpdateProcessor_0() {
        $this->jinit_Processor_0();
        $this->initFields_GyroSensorUpdateProcessor();
        return $this;
    }
    public function process_0() {
    }
}

\org\allbinary\input\gyro\GyroSensorUpdateProcessor::jclinit();

