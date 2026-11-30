<?php
// Generated Code Do Not Modify
namespace org\allbinary\game;

class Intermission extends \java\lang\Object_ implements \org\allbinary\game\IntermissionInterface {
    public $enabled = false;
    public $timeElapsedHelper = null;
    public $intermissionEnableListener = null;
    public static $jci_Intermission = false;

    public static function jclinit() {
        if (self::$jci_Intermission) {
            return;
        }
        self::$jci_Intermission = true;
    }

    public function initFields_Intermission() {
        $this->timeElapsedHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(0);
        $this->intermissionEnableListener = \org\allbinary\game\NullIntermissionEnableListener::getInstance_0();
        return $this;
    }
    public function jinit_Intermission_0() {
        $this->jinit_Object_0();
        $this->initFields_Intermission();
        return $this;
    }
    public function setListener_1($enableListener) {
        $this->intermissionEnableListener = $enableListener;
    }
    public function getTimeDelayHelper_0() {
        return $this->timeElapsedHelper;
    }
    public function setEnabled_1($enabled) {
        $this->enabled = $enabled;
        if ($this->isEnabled_0()) {
            $this->getTimeDelayHelper_0()->setStartTimeTNT_0();
        }
        $this->intermissionEnableListener->notifyIntermission_1($enabled);
    }
    public function isEnabled_0() {
        return $this->enabled;
    }
}

\org\allbinary\game\Intermission::jclinit();

