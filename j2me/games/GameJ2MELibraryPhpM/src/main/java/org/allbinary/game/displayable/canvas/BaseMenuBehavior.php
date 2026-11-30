<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class BaseMenuBehavior extends \java\lang\Object_ {
    public static $jci_BaseMenuBehavior = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BaseMenuBehavior) {
            return;
        }
        self::$jci_BaseMenuBehavior = true;
        self::$instance = (new \org\allbinary\game\displayable\canvas\BaseMenuBehavior())->jinit_BaseMenuBehavior_0();
    }

    public function initFields_BaseMenuBehavior() {
        return $this;
    }

    public function jinit_BaseMenuBehavior_0() {
        $this->jinit_Object_0();
        $this->initFields_BaseMenuBehavior();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function onDisplayChangeEvent_2($allBinaryGameCanvas, $displayChangeEvent) {
    }
    public function initSpecialPaint_1($allBinaryGameCanvas) {
        $allBinaryGameCanvas->setNonBotPaintableP_1(\org\allbinary\graphics\paint\NullPaintable::getInstance_0());
    }
    public function initMenu_1($allBinaryGameCanvas) {
    }
    public function updateMenu_1($allBinaryGameCanvas) {
    }
    public function popupMenu_1($allBinaryGameCanvas) {
    }
    public function closeMenu_1($allBinaryGameCanvas) {
    }
}

\org\allbinary\game\displayable\canvas\BaseMenuBehavior::jclinit();

