<?php
// Generated Code Do Not Modify
namespace org\allbinary\math;

class RectangleCollisionUtil extends \java\lang\Object_ {
    public static $jci_RectangleCollisionUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_RectangleCollisionUtil) {
            return;
        }
        self::$jci_RectangleCollisionUtil = true;
        self::$instance = (new \org\allbinary\math\RectangleCollisionUtil())->jinit_RectangleCollisionUtil_0();
    }

    public function initFields_RectangleCollisionUtil() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_RectangleCollisionUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_RectangleCollisionUtil();
        return $this;
    }
    public function isCollision_8($rectX1, $rectY1, $rectX2, $rectY2, $rect2X1, $rect2Y1, $rect2X2, $rect2Y2) {
        if ((((($rect2X1 >= $rectX2) || ($rect2Y1 >= $rectY2)) || ($rect2X2 <= $rectX1)) || ($rect2Y2 <= $rectY1))) {
            return false;
        } else {
            return true;
        }
    }
    public function isInside_6($rectX1, $rectY1, $rectX2, $rectY2, $x, $y) {
        if ((((($x >= $rectX2) || ($y >= $rectY2)) || ($x <= $rectX1)) || ($y <= $rectY1))) {
            return false;
        } else {
            return true;
        }
    }
}

\org\allbinary\math\RectangleCollisionUtil::jclinit();

