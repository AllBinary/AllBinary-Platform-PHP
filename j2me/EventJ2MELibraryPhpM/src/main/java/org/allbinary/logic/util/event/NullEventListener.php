<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\event;

class NullEventListener extends \java\lang\Object_ implements \org\allbinary\logic\util\event\EventListenerInterface {
    public static $jci_NullEventListener = false;
    public static $NULL_EVENT_LISTENER = null;

    public static function jclinit() {
        if (self::$jci_NullEventListener) {
            return;
        }
        self::$jci_NullEventListener = true;
        self::$NULL_EVENT_LISTENER = (new \org\allbinary\logic\util\event\NullEventListener())->jinit_NullEventListener_0();
    }

    public function initFields_NullEventListener() {
        return $this;
    }

    public function jinit_NullEventListener_0() {
        $this->jinit_Object_0();
        $this->initFields_NullEventListener();
        return $this;
    }
    public function onEvent_1($eventObject) {
    }
}

\org\allbinary\logic\util\event\NullEventListener::jclinit();

