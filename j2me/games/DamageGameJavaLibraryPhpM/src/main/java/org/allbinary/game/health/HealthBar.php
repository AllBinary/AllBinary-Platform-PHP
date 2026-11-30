<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\health;

class HealthBar extends \org\allbinary\graphics\paint\Paintable implements \org\allbinary\game\health\HealthListenerInterface {
    public $animationInterface = null;
    public $healthInterface = null;
    public $allbinaryLayer = null;
    public static $jci_HealthBar = false;

    public static function jclinit() {
        if (self::$jci_HealthBar) {
            return;
        }
        self::$jci_HealthBar = true;
    }

    public function initFields_HealthBar() {
        return $this;
    }
    public function jinit_HealthBar_4($layerInterface, $healthInterface, $animationInterface, $direction) {
        $this->jinit_Paintable_0();
        $this->initFields_HealthBar();
        $this->allbinaryLayer = $layerInterface;
        $this->animationInterface = $animationInterface;
        $this->healthInterface = $healthInterface;
        $this->healthInterface->addListener_1($this);
        $this->onHealthChange_0();
        return $this;
    }
    public function onHealthChange_0() {
        $this->animationInterface->onHealthChange_1(\JR::idiv(\JR::i32($this->healthInterface->getHealth_0() * $this->allbinaryLayer->getWidth_0()), $this->healthInterface->getMaxHealth_0()));
    }
    public function paint_1($graphics) {
        $this->animationInterface->paintXY_3($graphics, 0, 0);
    }
    public function paintThreed_1($graphics) {
        $this->animationInterface->paintThreedXYZ_4($graphics, 0, 0, 0);
    }
}

\org\allbinary\game\health\HealthBar::jclinit();

