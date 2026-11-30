<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\midlet;

class DemoGameMidletEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $demoGameMidletState = null;
    public static $jci_DemoGameMidletEvent = false;

    public static function jclinit() {
        if (self::$jci_DemoGameMidletEvent) {
            return;
        }
        self::$jci_DemoGameMidletEvent = true;
    }

    public function initFields_DemoGameMidletEvent() {
        return $this;
    }
    public function jinit_DemoGameMidletEvent_2($anyType, $demoGameMidletState) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_DemoGameMidletEvent();
        $this->demoGameMidletState = $demoGameMidletState;
        return $this;
    }
    public function init_1($anyType) {
        $this->setSource_1($anyType);
    }
    public function setDemoGameMidletState_1($demoGameMidletState) {
        $this->demoGameMidletState = $demoGameMidletState;
    }
    public function getDemoGameMidletState_0() {
        return $this->demoGameMidletState;
    }
}

\org\allbinary\game\midlet\DemoGameMidletEvent::jclinit();

