<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class MultipleScrollSelectionFormRectPaintable extends \org\allbinary\graphics\paint\Paintable {
    public $multipleScrollSelectionForm = null;
    public static $jci_MultipleScrollSelectionFormRectPaintable = false;

    public static function jclinit() {
        if (self::$jci_MultipleScrollSelectionFormRectPaintable) {
            return;
        }
        self::$jci_MultipleScrollSelectionFormRectPaintable = true;
    }

    public function initFields_MultipleScrollSelectionFormRectPaintable() {
        return $this;
    }
    public function jinit_MultipleScrollSelectionFormRectPaintable_1($multipleScrollSelectionForm) {
        $this->jinit_Paintable_0();
        $this->initFields_MultipleScrollSelectionFormRectPaintable();
        $this->multipleScrollSelectionForm = $multipleScrollSelectionForm;
        return $this;
    }
    public function paint_1($graphics) {
        $this->multipleScrollSelectionForm->fillRect_1($graphics);
    }
}

\org\allbinary\graphics\form\MultipleScrollSelectionFormRectPaintable::jclinit();

