<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\tools;

class Points extends \java\lang\Object_ implements \org\allbinary\graphics\j2me\workarea\tools\PointsInterface {
    public $pointVector = null;
    public static $jci_Points = false;

    public static function jclinit() {
        if (self::$jci_Points) {
            return;
        }
        self::$jci_Points = true;
    }

    public function initFields_Points() {
        return $this;
    }
    public function jinit_Points_0() {
        $this->jinit_Object_0();
        $this->initFields_Points();
        $this->pointVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function init_0() {
        $this->pointVector->clear_0();
    }
    public function getPoints_0() {
        return $this->pointVector;
    }
    public function addPoints_1($vector) {
        $this->pointVector->addAll2_1($vector);
    }
    public function isValid_0() {
        if (($this->pointVector->size_0() > 1)) {
            return true;
        } else {
            return false;
        }
    }
    public function getSize_0() {
        return $this->pointVector->size_0();
    }
}

\org\allbinary\graphics\j2me\workarea\tools\Points::jclinit();

