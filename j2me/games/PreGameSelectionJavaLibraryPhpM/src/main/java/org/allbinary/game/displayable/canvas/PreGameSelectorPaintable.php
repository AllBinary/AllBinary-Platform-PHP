<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class PreGameSelectorPaintable extends \org\allbinary\graphics\paint\InitUpdatePaintable {
    public $title = null;
    public $canvasDrawLineString = null;
    public $preGameScrollSelectionForm = null;
    public static $jci_PreGameSelectorPaintable = false;

    public static function jclinit() {
        if (self::$jci_PreGameSelectorPaintable) {
            return;
        }
        self::$jci_PreGameSelectorPaintable = true;
    }

    public function initFields_PreGameSelectorPaintable() {
        return $this;
    }
    public function jinit_PreGameSelectorPaintable_2($title, $preGameScrollSelectionForm) {
        $this->jinit_InitUpdatePaintable_0();
        $this->initFields_PreGameSelectorPaintable();
        $this->title = $title;
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $this->canvasDrawLineString = (new \org\allbinary\graphics\draw\CanvasDrawLineString())->jinit_CanvasDrawLineString_2($displayInfo->getLastHalfWidth_0(), 0);
        $this->preGameScrollSelectionForm = $preGameScrollSelectionForm;
        return $this;
    }
    public function update_0() {
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $this->canvasDrawLineString = (new \org\allbinary\graphics\draw\CanvasDrawLineString())->jinit_CanvasDrawLineString_2($displayInfo->getLastHalfWidth_0(), 0);
    }
    public function paint_1($graphics) {
        $graphics->setColor_1(\JV::intValue_0(\org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE));
        $this->canvasDrawLineString->paint_3($graphics, $this->title, 0);
        $this->getPreGameSelectionForm_0()->paint_1($graphics);
    }
    public function getPreGameSelectionForm_0() {
        return $this->preGameScrollSelectionForm;
    }
}

\org\allbinary\game\displayable\canvas\PreGameSelectorPaintable::jclinit();

