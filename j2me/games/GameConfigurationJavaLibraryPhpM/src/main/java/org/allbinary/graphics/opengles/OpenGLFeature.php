<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class OpenGLFeature extends \org\allbinary\game\configuration\feature\Feature {
    public static $jci_OpenGLFeature = false;

    public static function jclinit() {
        if (self::$jci_OpenGLFeature) {
            return;
        }
        self::$jci_OpenGLFeature = true;
    }

    public function initFields_OpenGLFeature() {
        return $this;
    }
    public function jinit_OpenGLFeature_1($name) {
        $this->jinit_Feature_1($name);
        $this->initFields_OpenGLFeature();
        return $this;
    }
}

\org\allbinary\graphics\opengles\OpenGLFeature::jclinit();

