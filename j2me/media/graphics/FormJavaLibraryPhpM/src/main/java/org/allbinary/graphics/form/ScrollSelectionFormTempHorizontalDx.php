<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class ScrollSelectionFormTempHorizontalDx extends \org\allbinary\graphics\form\ItemIndexDx {
    public $scrollSelectionForm = null;
    public static $jci_ScrollSelectionFormTempHorizontalDx = false;

    public static function jclinit() {
        if (self::$jci_ScrollSelectionFormTempHorizontalDx) {
            return;
        }
        self::$jci_ScrollSelectionFormTempHorizontalDx = true;
    }

    public function initFields_ScrollSelectionFormTempHorizontalDx() {
        return $this;
    }
    public function jinit_ScrollSelectionFormTempHorizontalDx_1($scrollSelectionForm) {
        $this->jinit_ItemIndexDx_0();
        $this->initFields_ScrollSelectionFormTempHorizontalDx();
        $this->scrollSelectionForm = $scrollSelectionForm;
        return $this;
    }
    public function getDx_4($index, $item, $dx, $dy) {
        return $this->scrollSelectionForm->getSelectedIndexForPointTempHorizontalDx_4($index, $item, $dx, $dy);
    }
}

\org\allbinary\graphics\form\ScrollSelectionFormTempHorizontalDx::jclinit();

