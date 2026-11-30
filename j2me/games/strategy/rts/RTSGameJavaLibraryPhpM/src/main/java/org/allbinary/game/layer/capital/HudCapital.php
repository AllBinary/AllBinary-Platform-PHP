<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\capital;

class HudCapital extends \org\allbinary\game\layer\capital\Capital {
    public $capitalGraphic = null;
    public static $jci_HudCapital = false;

    public static function jclinit() {
        if (self::$jci_HudCapital) {
            return;
        }
        self::$jci_HudCapital = true;
    }

    public function initFields_HudCapital() {
        return $this;
    }
    public function jinit_HudCapital_1($moneyGraphic) {
        $this->jinit_Capital_0();
        $this->initFields_HudCapital();
        $this->capitalGraphic = $moneyGraphic;
        return $this;
    }
    public function removeMoney_1($points) {
        parent::removeMoney_1($points);
        $this->capitalGraphic->reduce_1($points);
    }
    public function getTotalMoney_0() {
        return $this->capitalGraphic->get_0();
    }
    public function addMoney_1($points) {
        parent::addMoney_1($points);
        $this->capitalGraphic->add_1($points);
    }
}

\org\allbinary\game\layer\capital\HudCapital::jclinit();

