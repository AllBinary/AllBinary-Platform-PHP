<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form\item;

class CustomCustomItem extends \org\allbinary\graphics\form\item\ABCustomItem implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $updateMyFontProcessor = null;
    public $myFontProcessor = null;
    public static $jci_CustomCustomItem = false;

    public static function jclinit() {
        if (self::$jci_CustomCustomItem) {
            return;
        }
        self::$jci_CustomCustomItem = true;
    }

    public function initFields_CustomCustomItem() {
        $this->updateMyFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->myFontProcessor = $this->updateMyFontProcessor;
        return $this;
    }
    public function jinit_CustomCustomItem_3($label, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_ABCustomItem_3($label, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_CustomCustomItem();
        return $this;
    }
    public function updateMeasurement_1($graphics) {
    }
}

\org\allbinary\graphics\form\item\CustomCustomItem::jclinit();

