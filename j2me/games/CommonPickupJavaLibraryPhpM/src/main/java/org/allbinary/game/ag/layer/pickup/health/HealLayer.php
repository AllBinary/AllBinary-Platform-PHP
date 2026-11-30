<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\pickup\health;

class HealLayer extends \org\allbinary\layer\AllBinaryLayer implements \org\allbinary\game\health\HealthVisitorInterface {
    public static $jci_HealLayer = false;

    public static function jclinit() {
        if (self::$jci_HealLayer) {
            return;
        }
        self::$jci_HealLayer = true;
    }

    public function initFields_HealLayer() {
        return $this;
    }
    public function jinit_HealLayer_0() {
        $this->jinit_AllBinaryLayer_3(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO, 0, 0), \org\allbinary\view\ViewPosition::getInstanceD_0());
        $this->initFields_HealLayer();
        return $this;
    }
    public function paint_1($graphics) {
    }
    public function visit_1($healthInterface) {
        if ($healthInterface->isAlive_0()) {
            $healthInterface->healMax_0();
        } else {
            $this->logUtil->putF_3('Heal attempt on dead: Does not currently occur', $this, 'visit');
        }
    }
}

\org\allbinary\game\ag\layer\pickup\health\HealLayer::jclinit();

