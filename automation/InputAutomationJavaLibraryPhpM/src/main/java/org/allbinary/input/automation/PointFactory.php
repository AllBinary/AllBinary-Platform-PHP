<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation;

class PointFactory extends \java\lang\Object_ {
    public static $jci_PointFactory = false;
    public static $pointArray = null;

    public static function jclinit() {
        if (self::$jci_PointFactory) {
            return;
        }
        self::$jci_PointFactory = true;
        self::$pointArray = \JR::newArray2(3000, 3000, null);
    }

    public function initFields_PointFactory() {
        return $this;
    }
    public function jinit_PointFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PointFactory();
        return $this;
    }
    public static function getInstance_2($x, $y) {
        $point = self::$pointArray[$x][$y];
        if (($point === null)) {
            self::$pointArray[$x][$y] = (new \org\allbinary\input\automation\Point())->jinit_Point_2($x, $y);
            $point = self::$pointArray[$x][$y];
        }
        return $point;
    }
}

\org\allbinary\input\automation\PointFactory::jclinit();

