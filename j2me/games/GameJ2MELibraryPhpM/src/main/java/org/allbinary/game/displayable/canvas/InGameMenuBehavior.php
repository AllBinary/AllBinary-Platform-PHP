<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class InGameMenuBehavior extends \org\allbinary\game\displayable\canvas\BaseMenuBehavior {
    public static $jci_InGameMenuBehavior = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_InGameMenuBehavior) {
            return;
        }
        self::$jci_InGameMenuBehavior = true;
        self::$instanceC = (new \org\allbinary\game\displayable\canvas\InGameMenuBehavior())->jinit_InGameMenuBehavior_0();
    }

    public function initFields_InGameMenuBehavior() {
        return $this;
    }

    public function jinit_InGameMenuBehavior_0() {
        $this->jinit_BaseMenuBehavior_0();
        $this->initFields_InGameMenuBehavior();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function onDisplayChangeEvent_2($allBinaryGameCanvas, $displayChangeEvent) {
        $allBinaryGameCanvas->updateMenuFromEvent_1($displayChangeEvent);
    }
    public function initSpecialPaint_1($allBinaryGameCanvas) {
        $allBinaryGameCanvas->setNonBotPaintableP_1((new \org\allbinary\game\displayable\canvas\GameCanvasNonBotPaintable())->jinit_GameCanvasNonBotPaintable_1($allBinaryGameCanvas));
    }
    public function initMenu_1($allBinaryGameCanvas) {
        $allBinaryGameCanvas->initMenu2_0();
    }
    public function updateMenu_1($allBinaryGameCanvas) {
        $allBinaryGameCanvas->initMenu2_0();
    }
    public function popupMenu_1($allBinaryGameCanvas) {
        $allBinaryGameCanvas->popupMenu2_0();
    }
    public function closeMenu_1($allBinaryGameCanvas) {
        $allBinaryGameCanvas->closeMenu2_0();
    }
}

\org\allbinary\game\displayable\canvas\InGameMenuBehavior::jclinit();

