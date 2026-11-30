<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class HorizontalItemIndexDx extends \org\allbinary\graphics\form\ItemIndexDx {
    public $scrollCurrentSelectionForm = null;
    public static $jci_HorizontalItemIndexDx = false;

    public static function jclinit() {
        if (self::$jci_HorizontalItemIndexDx) {
            return;
        }
        self::$jci_HorizontalItemIndexDx = true;
    }

    public function initFields_HorizontalItemIndexDx() {
        return $this;
    }
    public function jinit_HorizontalItemIndexDx_1($scrollCurrentSelectionForm) {
        $this->jinit_ItemIndexDx_0();
        $this->initFields_HorizontalItemIndexDx();
        $this->scrollCurrentSelectionForm = $scrollCurrentSelectionForm;
        return $this;
    }
    public function getDx_4($index, $item, $dx, $dy) {
        return $this->scrollCurrentSelectionForm->getXHorizontalForm_4($index, $item, $dx, $dy);
    }
}

\org\allbinary\graphics\form\HorizontalItemIndexDx::jclinit();

