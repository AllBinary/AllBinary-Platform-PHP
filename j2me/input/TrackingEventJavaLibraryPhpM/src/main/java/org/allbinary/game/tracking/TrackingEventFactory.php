<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\tracking;

class TrackingEventFactory extends \java\lang\Object_ implements \org\allbinary\logic\util\event\AllBinaryEventObjectFactoryInterface {
    public static $jci_TrackingEventFactory = false;

    public static function jclinit() {
        if (self::$jci_TrackingEventFactory) {
            return;
        }
        self::$jci_TrackingEventFactory = true;
    }

    public function initFields_TrackingEventFactory() {
        return $this;
    }
    public function jinit_TrackingEventFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TrackingEventFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\game\tracking\TrackingEvent())->jinit_TrackingEvent_1(\org\allbinary\game\tracking\TrackingEventHandler::getInstance_0());
    }
}

\org\allbinary\game\tracking\TrackingEventFactory::jclinit();

