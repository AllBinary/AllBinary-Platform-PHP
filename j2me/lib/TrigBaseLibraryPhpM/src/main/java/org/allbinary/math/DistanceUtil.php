<?php
// Generated Code Do Not Modify
namespace org\allbinary\math;

class DistanceUtil extends \java\lang\Object_ {
    public $mathUtil = null;
    public static $jci_DistanceUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DistanceUtil) {
            return;
        }
        self::$jci_DistanceUtil = true;
        self::$instance = (new \org\allbinary\math\DistanceUtil())->jinit_DistanceUtil_0();
    }

    public function initFields_DistanceUtil() {
        $this->mathUtil = \org\allbinary\logic\math\MathUtil::getInstance_0();
        return $this;
    }

    public function jinit_DistanceUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_DistanceUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getDistance_4($x1, $y1, $x2, $y2) {
        $dx = \JR::i32($x1 - $x2);
        $dy = \JR::i32($y1 - $y2);
        return $this->mathUtil->sqrt_1(\JR::i32((\JR::i32($dx * $dx)) + (\JR::i32($dy * $dy))));
    }
}

\org\allbinary\math\DistanceUtil::jclinit();

