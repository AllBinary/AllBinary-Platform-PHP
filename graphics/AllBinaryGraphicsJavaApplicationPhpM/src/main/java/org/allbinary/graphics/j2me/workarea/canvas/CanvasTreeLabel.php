<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\canvas;

class CanvasTreeLabel extends \java\lang\Object_ {
    public $label = null;
    public static $jci_CanvasTreeLabel = false;

    public static function jclinit() {
        if (self::$jci_CanvasTreeLabel) {
            return;
        }
        self::$jci_CanvasTreeLabel = true;
    }

    public function initFields_CanvasTreeLabel() {
        return $this;
    }
    public function jinit_CanvasTreeLabel_1($str) {
        $this->jinit_Object_0();
        $this->initFields_CanvasTreeLabel();
        $this->label = $str;
        return $this;
    }
    public function toString_0() {
        return $this->label;
    }
}

\org\allbinary\graphics\j2me\workarea\canvas\CanvasTreeLabel::jclinit();

