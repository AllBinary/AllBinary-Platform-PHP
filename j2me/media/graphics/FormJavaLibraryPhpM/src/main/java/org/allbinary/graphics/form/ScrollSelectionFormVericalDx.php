<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class ScrollSelectionFormVericalDx extends \org\allbinary\graphics\form\ItemIndexDx {
    public $scrollSelectionForm = null;
    public static $jci_ScrollSelectionFormVericalDx = false;

    public static function jclinit() {
        if (self::$jci_ScrollSelectionFormVericalDx) {
            return;
        }
        self::$jci_ScrollSelectionFormVericalDx = true;
    }

    public function initFields_ScrollSelectionFormVericalDx() {
        return $this;
    }
    public function jinit_ScrollSelectionFormVericalDx_1($scrollSelectionForm) {
        $this->jinit_ItemIndexDx_0();
        $this->initFields_ScrollSelectionFormVericalDx();
        $this->scrollSelectionForm = $scrollSelectionForm;
        return $this;
    }
    public function getDx_4($index, $item, $dx, $dy) {
        return $this->scrollSelectionForm->getSelectedIndexForPointVerticalDx_4($index, $item, $dx, $dy);
    }
}

\org\allbinary\graphics\form\ScrollSelectionFormVericalDx::jclinit();

