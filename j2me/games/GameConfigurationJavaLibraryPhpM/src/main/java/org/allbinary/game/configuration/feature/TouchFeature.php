<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class TouchFeature extends \org\allbinary\game\configuration\feature\Feature {
    public static $jci_TouchFeature = false;

    public static function jclinit() {
        if (self::$jci_TouchFeature) {
            return;
        }
        self::$jci_TouchFeature = true;
    }

    public function initFields_TouchFeature() {
        return $this;
    }
    public function jinit_TouchFeature_1($name) {
        $this->jinit_Feature_1($name);
        $this->initFields_TouchFeature();
        return $this;
    }
}

\org\allbinary\game\configuration\feature\TouchFeature::jclinit();

