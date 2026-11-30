<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class CustomScreen extends \org\allbinary\graphics\form\CustomDisplayable {
    public static $jci_CustomScreen = false;

    public static function jclinit() {
        if (self::$jci_CustomScreen) {
            return;
        }
        self::$jci_CustomScreen = true;
    }

    public function initFields_CustomScreen() {
        return $this;
    }

    public function jinit_CustomScreen_0() {
        $this->jinit_CustomDisplayable_0();
        $this->initFields_CustomScreen();
        return $this;
    }
}

\org\allbinary\graphics\form\CustomScreen::jclinit();

