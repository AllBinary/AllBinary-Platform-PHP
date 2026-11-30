<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class MotionJ2MEGameInputMapping extends \org\allbinary\game\input\J2MEGameInputMapping {
    public static $jci_MotionJ2MEGameInputMapping = false;

    public static function jclinit() {
        if (self::$jci_MotionJ2MEGameInputMapping) {
            return;
        }
        self::$jci_MotionJ2MEGameInputMapping = true;
    }

    public function initFields_MotionJ2MEGameInputMapping() {
        return $this;
    }

    public function jinit_MotionJ2MEGameInputMapping_0() {
        $this->jinit_J2MEGameInputMapping_0();
        $this->initFields_MotionJ2MEGameInputMapping();
        return $this;
    }
    public function getDefault_0() {
        return (new \org\allbinary\game\input\MotionJ2MEDefaultGameInputMapping())->jinit_MotionJ2MEDefaultGameInputMapping_0()->getInputMapping_0();
    }
}

\org\allbinary\game\input\MotionJ2MEGameInputMapping::jclinit();

