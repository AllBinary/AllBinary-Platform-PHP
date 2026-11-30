<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form\item;

class CommandTextItem extends \org\allbinary\graphics\form\item\ABTextItem {
    public $command = null;
    public static $jci_CommandTextItem = false;

    public static function jclinit() {
        if (self::$jci_CommandTextItem) {
            return;
        }
        self::$jci_CommandTextItem = true;
    }

    public function initFields_CommandTextItem() {
        return $this;
    }
    public function jinit_CommandTextItem_5($command, $layout, $altText, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_ABTextItem_5($command->getLabel_0(), $layout, $altText, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_CommandTextItem();
        $this->command = $command;
        return $this;
    }
    public function isFocusable_0() {
        return true;
    }
    public function getCommand_0() {
        return $this->command;
    }
}

\org\allbinary\graphics\form\item\CommandTextItem::jclinit();

