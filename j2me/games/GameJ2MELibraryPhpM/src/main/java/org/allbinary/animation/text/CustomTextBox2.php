<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\text;

class CustomTextBox2 extends \org\allbinary\graphics\form\item\CustomTextBox {
    public static $jci_CustomTextBox2 = false;

    public static function jclinit() {
        if (self::$jci_CustomTextBox2) {
            return;
        }
        self::$jci_CustomTextBox2 = true;
    }

    public function initFields_CustomTextBox2() {
        return $this;
    }
    public function jinit_CustomTextBox2_8($cmdListener, $label, $text, $maxSize, $constraints, $font, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_CustomTextBox_8($cmdListener, $label, $text, $maxSize, $constraints, $font, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_CustomTextBox2();
        $this->getTextFieldItem_0()->setFocus_1(true);
        return $this;
    }
}

\org\allbinary\animation\text\CustomTextBox2::jclinit();

