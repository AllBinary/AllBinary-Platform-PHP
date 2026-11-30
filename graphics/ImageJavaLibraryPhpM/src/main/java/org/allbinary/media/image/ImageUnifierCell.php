<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageUnifierCell extends \java\lang\Object_ {
    public $width = null;
    public $height = null;
    public static $jci_ImageUnifierCell = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierCell) {
            return;
        }
        self::$jci_ImageUnifierCell = true;
    }

    public function initFields_ImageUnifierCell() {
        return $this;
    }
    public function jinit_ImageUnifierCell_2($width, $height) {
        $this->jinit_Object_0();
        $this->initFields_ImageUnifierCell();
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

\org\allbinary\media\image\ImageUnifierCell::jclinit();

