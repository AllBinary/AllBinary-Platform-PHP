<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form\item;

class ABTextItem extends \org\allbinary\graphics\form\item\CustomCustomItem implements \org\allbinary\graphics\form\item\ABCustomItemInterface {
    public static $jci_ABTextItem = false;

    public static function jclinit() {
        if (self::$jci_ABTextItem) {
            return;
        }
        self::$jci_ABTextItem = true;
    }

    public function initFields_ABTextItem() {
        return $this;
    }
    public function jinit_ABTextItem_5($label, $layout, $altText, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_CustomCustomItem_3($label, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_ABTextItem();
        return $this;
    }
    public function keyPressed_1($keyCode) {
    }
    public function paintUnselected_3($graphics, $x, $y) {
    }
    public function getLabelStringComponent_0() {
        return \org\allbinary\graphics\form\item\ABStringComponent::$NULL_STRING_COMPONENT;
    }
    public function getMinimumWidth_0() {
        return parent::getMinimumWidth_0();
    }
    public function getMinimumHeight_0() {
        return parent::getMinimumHeight_0();
    }
    public function getLabel_0() {
        return parent::getLabel_0();
    }
    public function paintXY_3($graphics, $x, $y) {
        parent::paintXY_3($graphics, $x, $y);
    }
}

\org\allbinary\graphics\form\item\ABTextItem::jclinit();

