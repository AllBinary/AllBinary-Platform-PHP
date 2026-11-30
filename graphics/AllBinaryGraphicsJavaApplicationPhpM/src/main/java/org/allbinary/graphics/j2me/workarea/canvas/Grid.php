<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\canvas;

class Grid extends \java\lang\Object_ {
    public $grid = null;
    public $isGridOn = false;
    public $isGridPossible = false;
    public $zoom = 0;
    public $isChanged = false;
    public static $jci_Grid = false;

    public static function jclinit() {
        if (self::$jci_Grid) {
            return;
        }
        self::$jci_Grid = true;
    }

    public function initFields_Grid() {
        $this->isGridOn = true;
        $this->isGridPossible = false;
        $this->zoom = 3;
        $this->isChanged = true;
        return $this;
    }
    public function jinit_Grid_0() {
        $this->jinit_Object_0();
        $this->initFields_Grid();
        return $this;
    }
    public function jinit_Grid_1($grid) {
        $this->jinit_Object_0();
        $this->initFields_Grid();
        $this->grid = $grid->grid;
        $this->showGrid_1($grid->isGridOn);
        $this->isGridPossible = $grid->isGridPossible;
        $this->setZoom_1($grid->getZoom_0());
        return $this;
    }
    public function isGridOn_0() {
        return $this->isGridOn;
    }
    public function isGridPossible_0() {
        return $this->isGridPossible;
    }
    public function getGrid_0() {
        return $this->grid;
    }
    public function getZoom_0() {
        return $this->zoom;
    }
    public function showGrid_1($value) {
        $this->isGridOn = $value;
    }
    public function setZoom_1($zoom) {
        $this->zoom = $zoom;
        if (($this->zoom < 1)) {
            $zoom = 1;
        }
        $this->isChanged = true;
    }
}

\org\allbinary\graphics\j2me\workarea\canvas\Grid::jclinit();

