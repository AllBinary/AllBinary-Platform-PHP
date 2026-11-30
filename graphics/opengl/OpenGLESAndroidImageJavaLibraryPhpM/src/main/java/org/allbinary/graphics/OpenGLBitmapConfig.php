<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class OpenGLBitmapConfig extends \java\lang\Object_ {
    public $bitmapConfig = null;
    public static $jci_OpenGLBitmapConfig = false;

    public static function jclinit() {
        if (self::$jci_OpenGLBitmapConfig) {
            return;
        }
        self::$jci_OpenGLBitmapConfig = true;
    }

    public function initFields_OpenGLBitmapConfig() {
        return $this;
    }
    public function jinit_OpenGLBitmapConfig_1($bitmapConfig) {
        $this->jinit_Object_0();
        $this->initFields_OpenGLBitmapConfig();
        $this->bitmapConfig = $bitmapConfig;
        return $this;
    }
}

\org\allbinary\graphics\OpenGLBitmapConfig::jclinit();

