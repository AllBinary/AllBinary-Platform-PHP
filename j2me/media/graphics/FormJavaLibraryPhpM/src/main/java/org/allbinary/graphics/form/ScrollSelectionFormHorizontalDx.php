<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class ScrollSelectionFormHorizontalDx extends \org\allbinary\graphics\form\ItemIndexDx {
    public $scrollSelectionForm = null;
    public static $jci_ScrollSelectionFormHorizontalDx = false;

    public static function jclinit() {
        if (self::$jci_ScrollSelectionFormHorizontalDx) {
            return;
        }
        self::$jci_ScrollSelectionFormHorizontalDx = true;
    }

    public function initFields_ScrollSelectionFormHorizontalDx() {
        return $this;
    }
    public function jinit_ScrollSelectionFormHorizontalDx_1($scrollSelectionForm) {
        $this->jinit_ItemIndexDx_0();
        $this->initFields_ScrollSelectionFormHorizontalDx();
        $this->scrollSelectionForm = $scrollSelectionForm;
        return $this;
    }
    public function getDx_4($index, $item, $dx, $dy) {
        return $this->scrollSelectionForm->getSelectedIndexForPointHorizontalDx_4($index, $item, $dx, $dy);
    }
}

\org\allbinary\graphics\form\ScrollSelectionFormHorizontalDx::jclinit();

