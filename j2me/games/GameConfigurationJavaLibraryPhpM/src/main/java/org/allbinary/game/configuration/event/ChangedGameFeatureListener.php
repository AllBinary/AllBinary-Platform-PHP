<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\event;

class ChangedGameFeatureListener extends \org\allbinary\game\configuration\event\BaseChangedGameFeatureListener {
    public static $jci_ChangedGameFeatureListener = false;
    public static $gameFeatureListener = null;

    public static function jclinit() {
        if (self::$jci_ChangedGameFeatureListener) {
            return;
        }
        self::$jci_ChangedGameFeatureListener = true;
        self::$gameFeatureListener = (new \org\allbinary\game\configuration\event\ChangedGameFeatureListener())->jinit_ChangedGameFeatureListener_0();
    }

    public function initFields_ChangedGameFeatureListener() {
        return $this;
    }

    public function jinit_ChangedGameFeatureListener_0() {
        $this->jinit_BaseChangedGameFeatureListener_0();
        $this->initFields_ChangedGameFeatureListener();
        return $this;
    }
    public static function getInstance_0() {
        return self::$gameFeatureListener;
    }
    public function isChangedGameConfiguration_1($gameConfiguration) {
        return \JV::contains_1($this->list, $gameConfiguration);
    }
}

\org\allbinary\game\configuration\event\ChangedGameFeatureListener::jclinit();

