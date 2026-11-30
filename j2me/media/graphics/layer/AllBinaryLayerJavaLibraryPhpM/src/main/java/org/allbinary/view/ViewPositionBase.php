<?php
// Generated Code Do Not Modify
namespace org\allbinary\view;

class ViewPositionBase extends \org\allbinary\graphics\GPoint {
    public static $jci_ViewPositionBase = false;
    public static $NULL_VIEW_POSITION = null;

    public static function jclinit() {
        if (self::$jci_ViewPositionBase) {
            return;
        }
        self::$jci_ViewPositionBase = true;
        self::$NULL_VIEW_POSITION = (new \org\allbinary\view\ViewPositionBase())->jinit_ViewPositionBase_3(0, 0, 0);
    }

    public function initFields_ViewPositionBase() {
        return $this;
    }
    public function jinit_ViewPositionBase_3($x, $y, $z) {
        $this->jinit_GPoint_3($x, $y, $z);
        $this->initFields_ViewPositionBase();
        return $this;
    }
    public function getX2_0() {
        return $this->getX_0();
    }
    public function getY2_0() {
        return $this->getY_0();
    }
    public function getZ2_0() {
        return $this->getZ_0();
    }
    public function setAllbinaryLayer_1($allbinaryLayer) {
    }
}

\org\allbinary\view\ViewPositionBase::jclinit();

