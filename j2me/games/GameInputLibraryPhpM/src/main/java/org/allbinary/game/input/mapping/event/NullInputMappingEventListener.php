<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\mapping\event;

class NullInputMappingEventListener extends \java\lang\Object_ implements \org\allbinary\game\input\mapping\event\InputMappingEventListenerInterface {
    public static $jci_NullInputMappingEventListener = false;
    public static $NULL_INPUT_MAPPING_EVENT_LISTENER = null;

    public static function jclinit() {
        if (self::$jci_NullInputMappingEventListener) {
            return;
        }
        self::$jci_NullInputMappingEventListener = true;
        self::$NULL_INPUT_MAPPING_EVENT_LISTENER = (new \org\allbinary\game\input\mapping\event\NullInputMappingEventListener())->jinit_NullInputMappingEventListener_0();
    }

    public function initFields_NullInputMappingEventListener() {
        return $this;
    }

    public function jinit_NullInputMappingEventListener_0() {
        $this->jinit_Object_0();
        $this->initFields_NullInputMappingEventListener();
        return $this;
    }
    public function onInputMappingEvent_1($inputMappingEvent) {
    }
    public function onEvent_1($eventObject) {
    }
}

\org\allbinary\game\input\mapping\event\NullInputMappingEventListener::jclinit();

