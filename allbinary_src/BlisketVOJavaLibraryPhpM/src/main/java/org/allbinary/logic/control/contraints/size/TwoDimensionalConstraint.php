<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\contraints\size;

class TwoDimensionalConstraint extends \java\lang\Object_ implements \org\allbinary\logic\control\contraints\size\TwoDimensionalConstraintInterface {
    public $widthSizeConstraintInterface = null;
    public $heightSizeConstraintInterface = null;
    public static $jci_TwoDimensionalConstraint = false;

    public static function jclinit() {
        if (self::$jci_TwoDimensionalConstraint) {
            return;
        }
        self::$jci_TwoDimensionalConstraint = true;
    }

    public function initFields_TwoDimensionalConstraint() {
        return $this;
    }
    public function jinit_TwoDimensionalConstraint_1($node) {
        $this->jinit_Object_0();
        $this->initFields_TwoDimensionalConstraint();
        return $this;
    }
    public function getHeight_0() {
        return $this->heightSizeConstraintInterface;
    }
    public function getWidth_0() {
        return $this->widthSizeConstraintInterface;
    }
    public function setHeight_1($heightSizeConstraintInterface) {
        $this->heightSizeConstraintInterface = $heightSizeConstraintInterface;
    }
    public function setWidth_1($widthSizeConstraintInterface) {
        $this->widthSizeConstraintInterface = $widthSizeConstraintInterface;
    }
}

\org\allbinary\logic\control\contraints\size\TwoDimensionalConstraint::jclinit();

