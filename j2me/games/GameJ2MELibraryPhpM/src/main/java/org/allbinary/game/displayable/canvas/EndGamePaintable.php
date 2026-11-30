<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class EndGamePaintable extends \org\allbinary\graphics\paint\Paintable {
    public $gameCanvas = null;
    public static $jci_EndGamePaintable = false;

    public static function jclinit() {
        if (self::$jci_EndGamePaintable) {
            return;
        }
        self::$jci_EndGamePaintable = true;
    }

    public function initFields_EndGamePaintable() {
        return $this;
    }
    public function jinit_EndGamePaintable_1($gameCanvas) {
        $this->jinit_Paintable_0();
        $this->initFields_EndGamePaintable();
        $this->gameCanvas = $gameCanvas;
        return $this;
    }
    public function paint_1($graphics) {
        $this->gameCanvas->paintGameOver_1($graphics);
    }
}

\org\allbinary\game\displayable\canvas\EndGamePaintable::jclinit();

