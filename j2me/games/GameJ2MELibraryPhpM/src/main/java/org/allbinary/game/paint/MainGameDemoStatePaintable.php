<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\paint;

class MainGameDemoStatePaintable extends \org\allbinary\graphics\paint\Paintable {
    public $ownershipPaintableInterface = null;
    public $menuPaintableInterface = null;
    public static $jci_MainGameDemoStatePaintable = false;

    public static function jclinit() {
        if (self::$jci_MainGameDemoStatePaintable) {
            return;
        }
        self::$jci_MainGameDemoStatePaintable = true;
    }

    public function initFields_MainGameDemoStatePaintable() {
        return $this;
    }
    public function jinit_MainGameDemoStatePaintable_2($ownershipPaintableInterface, $menuPaintableInterface) {
        $this->jinit_Paintable_0();
        $this->initFields_MainGameDemoStatePaintable();
        $this->ownershipPaintableInterface = $ownershipPaintableInterface;
        $this->menuPaintableInterface = $menuPaintableInterface;
        return $this;
    }
    public function paint_1($graphics) {
        $this->menuPaintableInterface->paint_1($graphics);
        $this->ownershipPaintableInterface->paint_1($graphics);
    }
    public function getOwnershipPaintableInterface_0() {
        return $this->ownershipPaintableInterface;
    }
    public function getMenuPaintableInterface_0() {
        return $this->menuPaintableInterface;
    }
}

\org\allbinary\game\paint\MainGameDemoStatePaintable::jclinit();

