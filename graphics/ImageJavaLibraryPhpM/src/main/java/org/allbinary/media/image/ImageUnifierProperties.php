<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageUnifierProperties extends \java\lang\Object_ {
    public $rows = null;
    public $columns = null;
    public $imageUnifierCell = null;
    public static $jci_ImageUnifierProperties = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierProperties) {
            return;
        }
        self::$jci_ImageUnifierProperties = true;
    }

    public function initFields_ImageUnifierProperties() {
        return $this;
    }
    public function jinit_ImageUnifierProperties_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageUnifierProperties();
        return $this;
    }
    public function getWidth_0() {
        return \JR::i32(\JN::intValue_0($this->getColumns_0()) * \JV::intValue_0($this->getImageUnifierCell_0()->getWidth_0()));
    }
    public function getHeight_0() {
        return \JR::i32(\JN::intValue_0($this->getRows_0()) * \JV::intValue_0($this->getImageUnifierCell_0()->getHeight_0()));
    }
    public function getRows_0() {
        return $this->rows;
    }
    public function setRows_1($rows) {
        $this->rows = $rows;
    }
    public function getColumns_0() {
        return $this->columns;
    }
    public function setColumns_1($columns) {
        $this->columns = $columns;
    }
    public function getImageUnifierCell_0() {
        return $this->imageUnifierCell;
    }
    public function setImageUnifierCell_1($imageUnifierCell) {
        $this->imageUnifierCell = $imageUnifierCell;
    }
}

\org\allbinary\media\image\ImageUnifierProperties::jclinit();

