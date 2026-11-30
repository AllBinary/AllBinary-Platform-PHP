<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class GraphicsFeature extends \org\allbinary\game\configuration\feature\Feature {
    public static $jci_GraphicsFeature = false;

    public static function jclinit() {
        if (self::$jci_GraphicsFeature) {
            return;
        }
        self::$jci_GraphicsFeature = true;
    }

    public function initFields_GraphicsFeature() {
        return $this;
    }
    public function jinit_GraphicsFeature_1($name) {
        $this->jinit_Feature_1($name);
        $this->initFields_GraphicsFeature();
        return $this;
    }
}

\org\allbinary\game\configuration\feature\GraphicsFeature::jclinit();

