<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class GameCanvasPaintHelper extends \org\allbinary\graphics\paint\ProcessPaintable {
    public $gameCanvas = null;
    public static $jci_GameCanvasPaintHelper = false;

    public static function jclinit() {
        if (self::$jci_GameCanvasPaintHelper) {
            return;
        }
        self::$jci_GameCanvasPaintHelper = true;
    }

    public function initFields_GameCanvasPaintHelper() {
        return $this;
    }
    public function jinit_GameCanvasPaintHelper_1($gameCanvas) {
        $this->jinit_ProcessPaintable_0();
        $this->initFields_GameCanvasPaintHelper();
        $this->gameCanvas = $gameCanvas;
        return $this;
    }
    public function process_0() {
    }
    public function paint_1($graphics) {
        $this->gameCanvas->draw_1($graphics);
    }
}

\org\allbinary\game\displayable\canvas\GameCanvasPaintHelper::jclinit();

