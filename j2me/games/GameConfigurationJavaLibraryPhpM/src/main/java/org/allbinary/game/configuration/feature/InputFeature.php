<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class InputFeature extends \org\allbinary\game\configuration\feature\Feature {
    public static $jci_InputFeature = false;

    public static function jclinit() {
        if (self::$jci_InputFeature) {
            return;
        }
        self::$jci_InputFeature = true;
    }

    public function initFields_InputFeature() {
        return $this;
    }
    public function jinit_InputFeature_1($name) {
        $this->jinit_Feature_1($name);
        $this->initFields_InputFeature();
        return $this;
    }
}

\org\allbinary\game\configuration\feature\InputFeature::jclinit();

