<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class FormPaintable extends \org\allbinary\graphics\paint\Paintable {
    public $form = null;
    public static $jci_FormPaintable = false;

    public static function jclinit() {
        if (self::$jci_FormPaintable) {
            return;
        }
        self::$jci_FormPaintable = true;
    }

    public function initFields_FormPaintable() {
        return $this;
    }
    public function jinit_FormPaintable_1($form) {
        $this->jinit_Paintable_0();
        $this->initFields_FormPaintable();
        $this->form = $form;
        return $this;
    }
    public function paint_1($graphics) {
        $this->form->paint_1($graphics);
    }
    public function getForm_0() {
        return $this->form;
    }
}

\org\allbinary\graphics\form\FormPaintable::jclinit();

