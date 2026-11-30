<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\event;

class GameFeatureEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $whatChanged = null;
    public static $jci_GameFeatureEvent = false;

    public static function jclinit() {
        if (self::$jci_GameFeatureEvent) {
            return;
        }
        self::$jci_GameFeatureEvent = true;
    }

    public function initFields_GameFeatureEvent() {
        return $this;
    }
    public function jinit_GameFeatureEvent_2($anyType, $whatChanged) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_GameFeatureEvent();
        $this->whatChanged = $whatChanged;
        return $this;
    }
    public function getWhatChanged_0() {
        return $this->whatChanged;
    }
    public function getGameOption_0() {
        return $this->getSource_0();
    }
}

\org\allbinary\game\configuration\event\GameFeatureEvent::jclinit();

