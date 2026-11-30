<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form\item;

class ABCustomImageItem extends \org\allbinary\graphics\form\item\ABCustomItem {
    public $yOffset = 0;
    public static $jci_ABCustomImageItem = false;

    public static function jclinit() {
        if (self::$jci_ABCustomImageItem) {
            return;
        }
        self::$jci_ABCustomImageItem = true;
    }

    public function initFields_ABCustomImageItem() {
        $this->yOffset = 0;
        return $this;
    }
    public function jinit_ABCustomImageItem_6($label, $image, $layout, $altText, $basicColor, $yOffset) {
        $this->jinit_ABCustomItem_3($label, $basicColor, $basicColor);
        $this->initFields_ABCustomImageItem();
        return $this;
    }
    public function getImage_0() {
        return \javax\microedition\lcdui\NullImage::$NULL_IMAGE;
    }
}

\org\allbinary\graphics\form\item\ABCustomImageItem::jclinit();

