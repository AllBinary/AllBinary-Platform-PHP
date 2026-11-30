<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\mapping\event;

class InputMappingEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $inputToGameKeyMapping = null;
    public static $jci_InputMappingEvent = false;

    public static function jclinit() {
        if (self::$jci_InputMappingEvent) {
            return;
        }
        self::$jci_InputMappingEvent = true;
    }

    public function initFields_InputMappingEvent() {
        $this->inputToGameKeyMapping = \org\allbinary\game\input\mapping\InputToGameKeyMapping::getNullInstance_0();
        return $this;
    }
    public function jinit_InputMappingEvent_1($anyType) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_InputMappingEvent();
        return $this;
    }
    public function setInputToGameKeyMapping_1($inputToGameKeyMapping) {
        $this->inputToGameKeyMapping = $inputToGameKeyMapping;
    }
    public function getInputToGameKeyMapping_0() {
        return $this->inputToGameKeyMapping;
    }
}

\org\allbinary\game\input\mapping\event\InputMappingEvent::jclinit();

