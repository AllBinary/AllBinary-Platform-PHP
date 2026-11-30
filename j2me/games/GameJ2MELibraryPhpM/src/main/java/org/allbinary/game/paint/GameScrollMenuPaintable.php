<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\paint;

class GameScrollMenuPaintable extends \org\allbinary\game\paint\BasicGameDemoPaintable implements \org\allbinary\graphics\color\ColorChangeListener {
    public static $jci_GameScrollMenuPaintable = false;

    public static function jclinit() {
        if (self::$jci_GameScrollMenuPaintable) {
            return;
        }
        self::$jci_GameScrollMenuPaintable = true;
    }

    public function initFields_GameScrollMenuPaintable() {
        return $this;
    }
    public function jinit_GameScrollMenuPaintable_4($mainDemoStatePaintable, $ownershipPaintable, $helpPaintableInterface, $basicColor) {
        $this->jinit_BasicGameDemoPaintable_3($mainDemoStatePaintable, $ownershipPaintable, $helpPaintableInterface);
        $this->initFields_GameScrollMenuPaintable();
        $this->setColor_1($basicColor);
        \org\allbinary\graphics\color\ColorChangeEventHandler::getInstance_0()->addListenerInterface_1($this);
        return $this;
    }
    public function setState_1($state) {
        $this->setCurrentStatePaintable_1($this->getMainDemoStatePaintable_0());
    }
    public function onEvent_1($eventObject) {
    }
    public function setColor_1($basicColor) {
        $mainGameDemoStatePaintable = $this->getMainDemoStatePaintable_0();
        $formPaintable = $mainGameDemoStatePaintable->getMenuPaintableInterface_0();
        $scrollSelectionForm = $formPaintable->getForm_0();
        $mainGameDemoStatePaintable->getOwnershipPaintableInterface_0()->setBasicColorP_1($basicColor);
        $scrollSelectionForm->setButtonBasicColor_1($basicColor);
        $item = null;
        $stringComponent = null;
        $index = \JR::i32($scrollSelectionForm->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $item = $scrollSelectionForm->get_1($index);
            $stringComponent = $item->getLabelStringComponent_0();
            if (($stringComponent !== null)) {
                $stringComponent->setForegroundBasicColor_1($basicColor);
            }
        }
    }
}

\org\allbinary\game\paint\GameScrollMenuPaintable::jclinit();

