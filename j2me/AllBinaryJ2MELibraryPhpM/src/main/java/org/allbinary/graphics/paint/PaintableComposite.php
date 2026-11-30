<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\paint;

class PaintableComposite extends \org\allbinary\graphics\paint\Paintable {
    public $paintableArray = null;
    public static $jci_PaintableComposite = false;

    public static function jclinit() {
        if (self::$jci_PaintableComposite) {
            return;
        }
        self::$jci_PaintableComposite = true;
    }

    public function initFields_PaintableComposite() {
        return $this;
    }
    public function jinit_PaintableComposite_1($paintableArray) {
        $this->jinit_Paintable_0();
        $this->initFields_PaintableComposite();
        $this->paintableArray = $paintableArray;
        return $this;
    }
    public function paint_1($graphics) {
        $index = \JR::i32(\count($this->paintableArray) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $this->paintableArray[$index]->paint_1($graphics);
        }
    }
    public function paintThreed_1($graphics) {
        $index = \JR::i32(\count($this->paintableArray) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $this->paintableArray[$index]->paintThreed_1($graphics);
        }
    }
}

\org\allbinary\graphics\paint\PaintableComposite::jclinit();

