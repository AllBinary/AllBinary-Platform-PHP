<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\hud\basic\life;

class LivesHudWidget extends \org\allbinary\game\graphics\hud\BasicHud implements \org\allbinary\graphics\paint\PaintableInterface {
    public $lifeInterface = null;
    public $xArray = null;
    public $animationInterface = null;
    public static $jci_LivesHudWidget = false;

    public static function jclinit() {
        if (self::$jci_LivesHudWidget) {
            return;
        }
        self::$jci_LivesHudWidget = true;
    }

    public function initFields_LivesHudWidget() {
        return $this;
    }
    public function jinit_LivesHudWidget_4($animationInterface, $lifeInterface, $location, $direction) {
        $this->jinit_BasicHud_4($location, $direction, 2, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE);
        $this->initFields_LivesHudWidget();
        $this->lifeInterface = $lifeInterface;
        $size = $this->getLifeInterface_0()->getMaxlives_0();
        $this->xArray = \JR::newArray($size, 0);
        $this->animationInterface = $animationInterface;
        $this->updateMaxWidth = \JR::i32($this->lifeInterface->getMaxlives_0() * 16);
        $this->updateMaxHeight = 16;
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        parent::updateMeasurement_1($graphics);
        $maxLives = $this->getLifeInterface_0()->getMaxlives_0();
        $index = 0;
        for (; ($index < $maxLives); $index = \JR::i32($index + 1)) {
            $this->xArray[$index] = \JR::i32($this->getX_0() + (\JR::i32($index * 16)));
        }
    }
    public function onDisplayChangeEvent_1($displayChangeEvent) {
        parent::onDisplayChangeEvent_1($displayChangeEvent);
        $this->myFontProcessor = $this->updateMyFontProcessor;
    }
    public function setX_1($x) {
        parent::setX_1($x);
        $this->myFontProcessor = $this->updateMyFontProcessor;
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
        $index = $this->getLifeInterface_0()->get_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationInterface->paintXY_3($graphics, $this->xArray[$index], $this->getY_0());
        }
    }
    public function paintThreed_1($graphics) {
    }
    public function getLifeInterface_0() {
        return $this->lifeInterface;
    }
}

\org\allbinary\game\ag\layer\hud\basic\life\LivesHudWidget::jclinit();

