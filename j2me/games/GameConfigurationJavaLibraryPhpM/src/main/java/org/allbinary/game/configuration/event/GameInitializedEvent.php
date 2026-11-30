<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\event;

class GameInitializedEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $resourceLoadingLevel = null;
    public $level = 0;
    public static $jci_GameInitializedEvent = false;

    public static function jclinit() {
        if (self::$jci_GameInitializedEvent) {
            return;
        }
        self::$jci_GameInitializedEvent = true;
    }

    public function initFields_GameInitializedEvent() {
        $this->resourceLoadingLevel = \org\allbinary\game\resource\ResourceLoadingLevelFactory::getInstance_0()->LEVEL;
        return $this;
    }
    public function jinit_GameInitializedEvent_1($anyType) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_GameInitializedEvent();
        return $this;
    }
    public function setLevel_1($level) {
        $this->level = $level;
        $this->resourceLoadingLevel = \org\allbinary\game\resource\ResourceLoadingLevelFactory::getInstance_0()->LEVEL;
    }
    public function getLevel_0() {
        return $this->level;
    }
    public function setResourceLoadingLevel_1($resourceLoadingLevel) {
        $this->resourceLoadingLevel = $resourceLoadingLevel;
        $this->level = $this->resourceLoadingLevel->getLevel_0();
    }
    public function getResourceLoadingLevel_0() {
        return $this->resourceLoadingLevel;
    }
}

\org\allbinary\game\configuration\event\GameInitializedEvent::jclinit();

