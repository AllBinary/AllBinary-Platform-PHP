<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\paint;

class BasicGameDemoPaintable extends \org\allbinary\graphics\paint\StatePaintable {
    public $mainDemoStatePaintable = null;
    public $ownershipPaintable = null;
    public $helpPaintableInterface = null;
    public $currentStatePaintable = null;
    public static $jci_BasicGameDemoPaintable = false;

    public static function jclinit() {
        if (self::$jci_BasicGameDemoPaintable) {
            return;
        }
        self::$jci_BasicGameDemoPaintable = true;
    }

    public function initFields_BasicGameDemoPaintable() {
        $this->currentStatePaintable = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
        return $this;
    }
    public function jinit_BasicGameDemoPaintable_3($mainDemoStatePaintable, $ownershipPaintable, $helpPaintableInterface) {
        $this->jinit_StatePaintable_0();
        $this->initFields_BasicGameDemoPaintable();
        $this->mainDemoStatePaintable = $mainDemoStatePaintable;
        $this->setCurrentStatePaintable_1(\org\allbinary\graphics\paint\NullPaintable::getInstance_0());
        $this->ownershipPaintable = $ownershipPaintable;
        $this->helpPaintableInterface = $helpPaintableInterface;
        return $this;
    }
    public function setState_1($state) {
        if (($state == 0)) {
            $this->setCurrentStatePaintable_1($this->getMainDemoStatePaintable_0());
        } else if (($state == 1)) {
            $this->setCurrentStatePaintable_1($this->helpPaintableInterface);
        } else {
            $this->setCurrentStatePaintable_1($this->ownershipPaintable);
        }
    }
    public function paint_1($graphics) {
        $this->getCurrentStatePaintable_0()->paint_1($graphics);
    }
    public function getHelpPaintableInterface_0() {
        return $this->helpPaintableInterface;
    }
    public function setCurrentStatePaintable_1($currentStatePaintable) {
        $this->currentStatePaintable = $currentStatePaintable;
    }
    public function getCurrentStatePaintable_0() {
        return $this->currentStatePaintable;
    }
    public function getMainDemoStatePaintable_0() {
        return $this->mainDemoStatePaintable;
    }
}

\org\allbinary\game\paint\BasicGameDemoPaintable::jclinit();

