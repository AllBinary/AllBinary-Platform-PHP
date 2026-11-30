<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class SensorFeature extends \org\allbinary\game\configuration\feature\Feature {
    public static $jci_SensorFeature = false;

    public static function jclinit() {
        if (self::$jci_SensorFeature) {
            return;
        }
        self::$jci_SensorFeature = true;
    }

    public function initFields_SensorFeature() {
        return $this;
    }
    public function jinit_SensorFeature_1($name) {
        $this->jinit_Feature_1($name);
        $this->initFields_SensorFeature();
        return $this;
    }
}

\org\allbinary\game\configuration\feature\SensorFeature::jclinit();

