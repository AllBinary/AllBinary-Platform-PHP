<?php
// Generated Code Do Not Modify
namespace org\allbinary\view;

class StaticViewPosition extends \org\allbinary\view\ViewPosition {
    public static $jci_StaticViewPosition = false;

    public static function jclinit() {
        if (self::$jci_StaticViewPosition) {
            return;
        }
        self::$jci_StaticViewPosition = true;
    }

    public function initFields_StaticViewPosition() {
        return $this;
    }
    public function jinit_StaticViewPosition_3($x, $y, $z) {
        $this->jinit_ViewPosition_3($x, $y, $z);
        $this->initFields_StaticViewPosition();
        return $this;
    }
    public function getX_0() {
        return $this->getRawX_0();
    }
    public function getY_0() {
        return $this->getRawY_0();
    }
    public function getZ_0() {
        return $this->getRawZ_0();
    }
}

\org\allbinary\view\StaticViewPosition::jclinit();

