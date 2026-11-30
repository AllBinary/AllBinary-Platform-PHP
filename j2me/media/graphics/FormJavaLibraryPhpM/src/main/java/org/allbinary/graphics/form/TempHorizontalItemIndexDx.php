<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class TempHorizontalItemIndexDx extends \org\allbinary\graphics\form\ItemIndexDx {
    public $scrollCurrentSelectionForm = null;
    public static $jci_TempHorizontalItemIndexDx = false;

    public static function jclinit() {
        if (self::$jci_TempHorizontalItemIndexDx) {
            return;
        }
        self::$jci_TempHorizontalItemIndexDx = true;
    }

    public function initFields_TempHorizontalItemIndexDx() {
        return $this;
    }
    public function jinit_TempHorizontalItemIndexDx_1($scrollCurrentSelectionForm) {
        $this->jinit_ItemIndexDx_0();
        $this->initFields_TempHorizontalItemIndexDx();
        $this->scrollCurrentSelectionForm = $scrollCurrentSelectionForm;
        return $this;
    }
    public function getDx_4($index, $item, $dx, $dy) {
        return $this->scrollCurrentSelectionForm->getXTempHorizontalForm_4($index, $item, $dx, $dy);
    }
}

\org\allbinary\graphics\form\TempHorizontalItemIndexDx::jclinit();

