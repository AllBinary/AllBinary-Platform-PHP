<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\physics\acceleration;

class BasicAccelerationProperties extends \java\lang\Object_ {
    public $forward = 0;
    public $reverse = 0;
    public static $jci_BasicAccelerationProperties = false;

    public static function jclinit() {
        if (self::$jci_BasicAccelerationProperties) {
            return;
        }
        self::$jci_BasicAccelerationProperties = true;
    }

    public function initFields_BasicAccelerationProperties() {
        return $this;
    }
    public function jinit_BasicAccelerationProperties_2($forward, $reverse) {
        $this->jinit_Object_0();
        $this->initFields_BasicAccelerationProperties();
        $this->setForward_1($forward);
        $this->setReverse_1($reverse);
        return $this;
    }
    public function setReverse_1($reverse) {
        $this->reverse = $reverse;
    }
    public function getReverse_0() {
        return $this->reverse;
    }
    public function setForward_1($forward) {
        $this->forward = $forward;
    }
    public function getForward_0() {
        return $this->forward;
    }
}

\org\allbinary\game\physics\acceleration\BasicAccelerationProperties::jclinit();

