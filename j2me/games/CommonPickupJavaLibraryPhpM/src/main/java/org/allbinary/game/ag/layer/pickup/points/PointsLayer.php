<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\pickup\points;

class PointsLayer extends \org\allbinary\layer\AllBinaryLayer {
    public $points = 0;
    public static $jci_PointsLayer = false;

    public static function jclinit() {
        if (self::$jci_PointsLayer) {
            return;
        }
        self::$jci_PointsLayer = true;
    }

    public function initFields_PointsLayer() {
        return $this;
    }
    public function jinit_PointsLayer_1($points) {
        $this->jinit_AllBinaryLayer_3(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO, 0, 0), \org\allbinary\view\ViewPosition::getInstanceD_0());
        $this->initFields_PointsLayer();
        $this->points = $points;
        return $this;
    }
    public function paint_1($graphics) {
    }
    public function visit_1($scoreableInterface) {
        $scoreableInterface->addPoints_1($this->points);
    }
}

\org\allbinary\game\ag\layer\pickup\points\PointsLayer::jclinit();

