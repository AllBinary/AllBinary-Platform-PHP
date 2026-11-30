<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class GameFeature extends \org\allbinary\game\configuration\feature\Feature {
    public static $jci_GameFeature = false;

    public static function jclinit() {
        if (self::$jci_GameFeature) {
            return;
        }
        self::$jci_GameFeature = true;
    }

    public function initFields_GameFeature() {
        return $this;
    }
    public function jinit_GameFeature_1($name) {
        $this->jinit_Feature_1($name);
        $this->initFields_GameFeature();
        return $this;
    }
}

\org\allbinary\game\configuration\feature\GameFeature::jclinit();

