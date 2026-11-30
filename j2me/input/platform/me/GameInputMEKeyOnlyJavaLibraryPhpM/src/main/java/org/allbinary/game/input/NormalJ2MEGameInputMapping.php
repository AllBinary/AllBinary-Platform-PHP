<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class NormalJ2MEGameInputMapping extends \org\allbinary\game\input\J2MEGameInputMapping {
    public static $jci_NormalJ2MEGameInputMapping = false;

    public static function jclinit() {
        if (self::$jci_NormalJ2MEGameInputMapping) {
            return;
        }
        self::$jci_NormalJ2MEGameInputMapping = true;
    }

    public function initFields_NormalJ2MEGameInputMapping() {
        return $this;
    }

    public function jinit_NormalJ2MEGameInputMapping_0() {
        $this->jinit_J2MEGameInputMapping_0();
        $this->initFields_NormalJ2MEGameInputMapping();
        return $this;
    }
    public function getDefault_0() {
        return (new \org\allbinary\game\input\NormalJ2MEDefaultGameInputMapping())->jinit_NormalJ2MEDefaultGameInputMapping_0()->getInputMapping_0();
    }
}

\org\allbinary\game\input\NormalJ2MEGameInputMapping::jclinit();

