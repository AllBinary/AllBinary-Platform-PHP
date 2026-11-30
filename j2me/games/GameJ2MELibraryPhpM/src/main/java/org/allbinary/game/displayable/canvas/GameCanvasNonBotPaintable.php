<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class GameCanvasNonBotPaintable extends \org\allbinary\graphics\paint\Paintable {
    public $gameCanvas = null;
    public static $jci_GameCanvasNonBotPaintable = false;

    public static function jclinit() {
        if (self::$jci_GameCanvasNonBotPaintable) {
            return;
        }
        self::$jci_GameCanvasNonBotPaintable = true;
    }

    public function initFields_GameCanvasNonBotPaintable() {
        return $this;
    }
    public function jinit_GameCanvasNonBotPaintable_1($gameCanvas) {
        $this->jinit_Paintable_0();
        $this->initFields_GameCanvasNonBotPaintable();
        $this->gameCanvas = $gameCanvas;
        return $this;
    }
    public function paint_1($graphics) {
        $this->gameCanvas->nonBotPaint_1($graphics);
    }
}

\org\allbinary\game\displayable\canvas\GameCanvasNonBotPaintable::jclinit();

