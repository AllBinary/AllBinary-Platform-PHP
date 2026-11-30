<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\canvas;

class IntegerDimension extends \java\lang\Object_ {
    public $width = 0;
    public $height = 0;
    public static $jci_IntegerDimension = false;

    public static function jclinit() {
        if (self::$jci_IntegerDimension) {
            return;
        }
        self::$jci_IntegerDimension = true;
    }

    public function initFields_IntegerDimension() {
        return $this;
    }
    public function jinit_IntegerDimension_2($width, $height) {
        $this->jinit_Object_0();
        $this->initFields_IntegerDimension();
        $this->setWidth_1($width);
        $this->setHeight_1($height);
        return $this;
    }
    public function getWidth_0() {
        return $this->width;
    }
    public function setWidth_1($width) {
        $this->width = $width;
    }
    public function getHeight_0() {
        return $this->height;
    }
    public function setHeight_1($height) {
        $this->height = $height;
    }
}

\org\allbinary\graphics\j2me\workarea\canvas\IntegerDimension::jclinit();

