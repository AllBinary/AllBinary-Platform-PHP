<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class ScrollSelectionFormVerticalPaintable extends \org\allbinary\graphics\form\ItemIndexPaintable {
    public $scrollSelectionForm = null;
    public static $jci_ScrollSelectionFormVerticalPaintable = false;

    public static function jclinit() {
        if (self::$jci_ScrollSelectionFormVerticalPaintable) {
            return;
        }
        self::$jci_ScrollSelectionFormVerticalPaintable = true;
    }

    public function initFields_ScrollSelectionFormVerticalPaintable() {
        return $this;
    }
    public function jinit_ScrollSelectionFormVerticalPaintable_1($scrollSelectionForm) {
        $this->jinit_ItemIndexPaintable_0();
        $this->initFields_ScrollSelectionFormVerticalPaintable();
        $this->scrollSelectionForm = $scrollSelectionForm;
        return $this;
    }
    public function paint_5($graphics, $index, $item, $dx, $dy) {
        return $this->scrollSelectionForm->paintItemVertical_5($graphics, $index, $item, $dx, $dy);
    }
}

\org\allbinary\graphics\form\ScrollSelectionFormVerticalPaintable::jclinit();

