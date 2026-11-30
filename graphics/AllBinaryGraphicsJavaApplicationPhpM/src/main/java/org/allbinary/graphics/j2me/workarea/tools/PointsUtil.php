<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\tools;

class PointsUtil extends \java\lang\Object_ {
    public static $jci_PointsUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PointsUtil) {
            return;
        }
        self::$jci_PointsUtil = true;
        self::$instance = (new \org\allbinary\graphics\j2me\workarea\tools\PointsUtil())->jinit_PointsUtil_0();
    }

    public function initFields_PointsUtil() {
        return $this;
    }

    public function jinit_PointsUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_PointsUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function doTransforms_3($pointVector, $angle, $fulcrumPoint) {
        return \org\allbinary\animation\VectorRotationGenerator::getInstance_0()->getListAtAngle_4($fulcrumPoint->getX_0(), $fulcrumPoint->getY_0(), $pointVector, \org\allbinary\math\AngleFactory::getInstance_0()->getAt_1(\JN::intValue_0($angle)));
    }
}

\org\allbinary\graphics\j2me\workarea\tools\PointsUtil::jclinit();

