<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class ScrollSelectionFormTempHorizontalPaintable extends \org\allbinary\graphics\form\ItemIndexPaintable {
    public $scrollSelectionForm = null;
    public static $jci_ScrollSelectionFormTempHorizontalPaintable = false;

    public static function jclinit() {
        if (self::$jci_ScrollSelectionFormTempHorizontalPaintable) {
            return;
        }
        self::$jci_ScrollSelectionFormTempHorizontalPaintable = true;
    }

    public function initFields_ScrollSelectionFormTempHorizontalPaintable() {
        return $this;
    }
    public function jinit_ScrollSelectionFormTempHorizontalPaintable_1($scrollSelectionForm) {
        $this->jinit_ItemIndexPaintable_0();
        $this->initFields_ScrollSelectionFormTempHorizontalPaintable();
        $this->scrollSelectionForm = $scrollSelectionForm;
        return $this;
    }
    public function paint_5($graphics, $index, $item, $dx, $dy) {
        return $this->scrollSelectionForm->paintItemTempHorizontal_5($graphics, $index, $item, $dx, $dy);
    }
}

\org\allbinary\graphics\form\ScrollSelectionFormTempHorizontalPaintable::jclinit();

