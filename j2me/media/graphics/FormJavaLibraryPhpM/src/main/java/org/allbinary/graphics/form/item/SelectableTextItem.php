<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form\item;

class SelectableTextItem extends \org\allbinary\graphics\form\item\ABTextItem {
    public static $jci_SelectableTextItem = false;

    public static function jclinit() {
        if (self::$jci_SelectableTextItem) {
            return;
        }
        self::$jci_SelectableTextItem = true;
    }

    public function initFields_SelectableTextItem() {
        return $this;
    }
    public function jinit_SelectableTextItem_5($label, $layout, $altText, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_ABTextItem_5($label, $layout, $altText, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_SelectableTextItem();
        return $this;
    }
    public function isFocusable_0() {
        return true;
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->myFontProcessor->process_1($graphics);
        $stringComponent = $this->getLabelStringComponent_0();
        if (($stringComponent !== null)) {
            $graphics->setColor_1(\JV::intValue_0($stringComponent->getForegroundBasicColor_0()));
        }
        $graphics->drawString_4($this->getLabel_0(), \JR::i32($x + 2), $y, 0);
    }
}

\org\allbinary\graphics\form\item\SelectableTextItem::jclinit();

