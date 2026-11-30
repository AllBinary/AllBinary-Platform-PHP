<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion\event;

class AnalogControllerConfigurationEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public static $jci_AnalogControllerConfigurationEvent = false;

    public static function jclinit() {
        if (self::$jci_AnalogControllerConfigurationEvent) {
            return;
        }
        self::$jci_AnalogControllerConfigurationEvent = true;
    }

    public function initFields_AnalogControllerConfigurationEvent() {
        return $this;
    }
    public function jinit_AnalogControllerConfigurationEvent_1($anyType) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_AnalogControllerConfigurationEvent();
        return $this;
    }
}

\org\allbinary\android\input\motion\event\AnalogControllerConfigurationEvent::jclinit();

