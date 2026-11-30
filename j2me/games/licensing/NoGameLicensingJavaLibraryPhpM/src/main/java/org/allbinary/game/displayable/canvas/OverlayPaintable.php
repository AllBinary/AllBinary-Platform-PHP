<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class OverlayPaintable extends \org\allbinary\graphics\paint\InitUpdatePaintable {
    public $logUtil = null;
    public static $jci_OverlayPaintable = false;

    public static function jclinit() {
        if (self::$jci_OverlayPaintable) {
            return;
        }
        self::$jci_OverlayPaintable = true;
    }

    public function initFields_OverlayPaintable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OverlayPaintable_0() {
        $this->jinit_InitUpdatePaintable_0();
        $this->initFields_OverlayPaintable();
        return $this;
    }
    public function update_0() {
        try {
        } catch (\Throwable $jxN68616) {
            $jcN68616 = \JR::caught($jxN68616);
            if (($jcN68616 instanceof \java\lang\Exception)) {
                $e = $jcN68616;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->UPDATE, $e);
            } else {
                throw $jxN68616;
            }
        }
    }
    public function paint_1($graphics) {
    }
}

\org\allbinary\game\displayable\canvas\OverlayPaintable::jclinit();

