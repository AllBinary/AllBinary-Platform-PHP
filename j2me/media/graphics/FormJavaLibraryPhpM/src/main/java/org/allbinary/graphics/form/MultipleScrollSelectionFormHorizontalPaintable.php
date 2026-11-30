<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class MultipleScrollSelectionFormHorizontalPaintable extends \org\allbinary\graphics\form\ItemIndexPaintable {
    public $multipleScrollSelectionForm = null;
    public static $jci_MultipleScrollSelectionFormHorizontalPaintable = false;

    public static function jclinit() {
        if (self::$jci_MultipleScrollSelectionFormHorizontalPaintable) {
            return;
        }
        self::$jci_MultipleScrollSelectionFormHorizontalPaintable = true;
    }

    public function initFields_MultipleScrollSelectionFormHorizontalPaintable() {
        return $this;
    }
    public function jinit_MultipleScrollSelectionFormHorizontalPaintable_1($multipleScrollSelectionForm) {
        $this->jinit_ItemIndexPaintable_0();
        $this->initFields_MultipleScrollSelectionFormHorizontalPaintable();
        $this->multipleScrollSelectionForm = $multipleScrollSelectionForm;
        return $this;
    }
    public function paint_5($graphics, $index, $item, $dx, $dy) {
        return $this->multipleScrollSelectionForm->paintHorizontal_5($graphics, $index, $item, $dx, $dy);
    }
}

\org\allbinary\graphics\form\MultipleScrollSelectionFormHorizontalPaintable::jclinit();

