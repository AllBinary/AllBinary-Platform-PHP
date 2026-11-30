<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class ScrollSelectionFormHorizontalPaintable extends \org\allbinary\graphics\form\ItemIndexPaintable {
    public $scrollSelectionForm = null;
    public static $jci_ScrollSelectionFormHorizontalPaintable = false;

    public static function jclinit() {
        if (self::$jci_ScrollSelectionFormHorizontalPaintable) {
            return;
        }
        self::$jci_ScrollSelectionFormHorizontalPaintable = true;
    }

    public function initFields_ScrollSelectionFormHorizontalPaintable() {
        return $this;
    }
    public function jinit_ScrollSelectionFormHorizontalPaintable_1($scrollSelectionForm) {
        $this->jinit_ItemIndexPaintable_0();
        $this->initFields_ScrollSelectionFormHorizontalPaintable();
        $this->scrollSelectionForm = $scrollSelectionForm;
        return $this;
    }
    public function paint_5($graphics, $index, $item, $dx, $dy) {
        return $this->scrollSelectionForm->paintItemHorizontal_5($graphics, $index, $item, $dx, $dy);
    }
}

\org\allbinary\graphics\form\ScrollSelectionFormHorizontalPaintable::jclinit();

