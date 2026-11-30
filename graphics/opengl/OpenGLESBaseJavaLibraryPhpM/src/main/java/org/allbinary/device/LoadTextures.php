<?php
// Generated Code Do Not Modify
namespace org\allbinary\device;

class LoadTextures extends \java\lang\Object_ {
    public static $jci_LoadTextures = false;

    public static function jclinit() {
        if (self::$jci_LoadTextures) {
            return;
        }
        self::$jci_LoadTextures = true;
    }

    public function initFields_LoadTextures() {
        return $this;
    }

    public function jinit_LoadTextures_0() {
        $this->jinit_Object_0();
        $this->initFields_LoadTextures();
        return $this;
    }
    public function load_1($gl) {
    }
}

\org\allbinary\device\LoadTextures::jclinit();

