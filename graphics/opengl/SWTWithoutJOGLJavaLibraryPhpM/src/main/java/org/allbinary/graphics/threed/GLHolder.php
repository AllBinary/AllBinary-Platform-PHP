<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\threed;

class GLHolder extends \java\lang\Object_ {
    public $isCreated = false;
    public static $jci_GLHolder = false;

    public static function jclinit() {
        if (self::$jci_GLHolder) {
            return;
        }
        self::$jci_GLHolder = true;
    }

    public function initFields_GLHolder() {
        $this->isCreated = true;
        return $this;
    }
    public function jinit_GLHolder_0() {
        $this->jinit_Object_0();
        $this->initFields_GLHolder();
        return $this;
    }
    public function runOnSurfaceCreated_1($renderer) {
    }
    public function runOnSurfaceChanged_3($renderer, $width, $height) {
    }
    public function run_1($renderer) {
    }
}

\org\allbinary\graphics\threed\GLHolder::jclinit();

