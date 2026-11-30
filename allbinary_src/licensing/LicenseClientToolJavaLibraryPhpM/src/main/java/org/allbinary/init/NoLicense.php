<?php
// Generated Code Do Not Modify
namespace org\allbinary\init;

class NoLicense extends \java\lang\Object_ {
    public static $jci_NoLicense = false;

    public static function jclinit() {
        if (self::$jci_NoLicense) {
            return;
        }
        self::$jci_NoLicense = true;
    }

    public function initFields_NoLicense() {
        return $this;
    }
    public function jinit_NoLicense_0() {
        $this->jinit_Object_0();
        $this->initFields_NoLicense();
        return $this;
    }
    public static function init_2($classLoader, $pathString) {
        \org\allbinary\globals\Globals::init_2($classLoader, $pathString);
    }
}

\org\allbinary\init\NoLicense::jclinit();

