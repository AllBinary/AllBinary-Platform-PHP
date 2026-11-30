<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class PreGameScrollSelectionForm extends \org\allbinary\graphics\form\ScrollCurrentSelectionForm {
    public static $jci_PreGameScrollSelectionForm = false;

    public static function jclinit() {
        if (self::$jci_PreGameScrollSelectionForm) {
            return;
        }
        self::$jci_PreGameScrollSelectionForm = true;
    }

    public function initFields_PreGameScrollSelectionForm() {
        return $this;
    }
    public function jinit_PreGameScrollSelectionForm_5($title, $items, $formPaintableFactory, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_ScrollCurrentSelectionForm_8($title, $items, $formPaintableFactory, 0, 3, false, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_PreGameScrollSelectionForm();
        return $this;
    }
    public function init_1($rectangle) {
        parent::init_2($rectangle, \org\allbinary\graphics\form\FormTypeFactory::getInstance_0()->TEMP_HORIZONTAL_FORM);
    }
}

\org\allbinary\game\displayable\canvas\PreGameScrollSelectionForm::jclinit();

