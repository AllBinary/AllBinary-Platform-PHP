<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\event;

class EventStrings extends \java\lang\Object_ {
    public $PERFORMANCE_MESSAGE = null;
    public $TOTAL_LISTENERS = null;
    public $LISTENER_LABEL = null;
    public $FIRE_EVENT = null;
    public static $jci_EventStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_EventStrings) {
            return;
        }
        self::$jci_EventStrings = true;
        self::$instance = (new \org\allbinary\logic\util\event\EventStrings())->jinit_EventStrings_0();
    }

    public function initFields_EventStrings() {
        $this->PERFORMANCE_MESSAGE = 'Use Custom onEvent Methods for needed optimization';
        $this->TOTAL_LISTENERS = 'Total Listeners: ';
        $this->LISTENER_LABEL = ' Listener: ';
        $this->FIRE_EVENT = 'fireEvent';
        return $this;
    }

    public function jinit_EventStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_EventStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\util\event\EventStrings::jclinit();

