<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\pickup\life;

class LifeLayer extends \org\allbinary\layer\AllBinaryLayer implements \org\allbinary\game\ag\life\LifeVisitorInterface {
    public static $jci_LifeLayer = false;

    public static function jclinit() {
        if (self::$jci_LifeLayer) {
            return;
        }
        self::$jci_LifeLayer = true;
    }

    public function initFields_LifeLayer() {
        return $this;
    }
    public function jinit_LifeLayer_0() {
        $this->jinit_AllBinaryLayer_3(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO, 0, 0), \org\allbinary\view\ViewPosition::getInstanceD_0());
        $this->initFields_LifeLayer();
        return $this;
    }
    public function paint_1($graphics) {
    }
    public function visit_1($lifeInterface) {
        $lifeInterface->add_1(\JR::i16(1));
    }
}

\org\allbinary\game\ag\layer\pickup\life\LifeLayer::jclinit();

