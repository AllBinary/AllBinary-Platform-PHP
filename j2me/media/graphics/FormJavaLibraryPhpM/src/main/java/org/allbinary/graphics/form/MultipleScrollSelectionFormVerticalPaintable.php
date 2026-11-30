<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class MultipleScrollSelectionFormVerticalPaintable extends \org\allbinary\graphics\form\ItemIndexPaintable {
    public $multipleScrollSelectionForm = null;
    public static $jci_MultipleScrollSelectionFormVerticalPaintable = false;

    public static function jclinit() {
        if (self::$jci_MultipleScrollSelectionFormVerticalPaintable) {
            return;
        }
        self::$jci_MultipleScrollSelectionFormVerticalPaintable = true;
    }

    public function initFields_MultipleScrollSelectionFormVerticalPaintable() {
        return $this;
    }
    public function jinit_MultipleScrollSelectionFormVerticalPaintable_1($multipleScrollSelectionForm) {
        $this->jinit_ItemIndexPaintable_0();
        $this->initFields_MultipleScrollSelectionFormVerticalPaintable();
        $this->multipleScrollSelectionForm = $multipleScrollSelectionForm;
        return $this;
    }
    public function paint_5($graphics, $index, $item, $dx, $dy) {
        return $this->multipleScrollSelectionForm->paintVertical_5($graphics, $index, $item, $dx, $dy);
    }
}

\org\allbinary\graphics\form\MultipleScrollSelectionFormVerticalPaintable::jclinit();

