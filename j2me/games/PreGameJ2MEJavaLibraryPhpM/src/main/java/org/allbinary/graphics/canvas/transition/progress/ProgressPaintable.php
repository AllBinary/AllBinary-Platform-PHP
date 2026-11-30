<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\canvas\transition\progress;

class ProgressPaintable extends \org\allbinary\graphics\paint\Paintable {
    public $progressCanvas = null;
    public static $jci_ProgressPaintable = false;

    public static function jclinit() {
        if (self::$jci_ProgressPaintable) {
            return;
        }
        self::$jci_ProgressPaintable = true;
    }

    public function initFields_ProgressPaintable() {
        return $this;
    }
    public function jinit_ProgressPaintable_1($progressCanvas) {
        $this->jinit_Paintable_0();
        $this->initFields_ProgressPaintable();
        $this->progressCanvas = $progressCanvas;
        return $this;
    }
    public function paint_1($graphics) {
        $this->progressCanvas->paint2_1($graphics);
    }
}

\org\allbinary\graphics\canvas\transition\progress\ProgressPaintable::jclinit();

