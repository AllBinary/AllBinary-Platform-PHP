<?php
// Generated Code Do Not Modify
namespace org\allbinary\collision;

class RectangleCollisionUtil extends \java\lang\Object_ {
    public static $jci_RectangleCollisionUtil = false;

    public static function jclinit() {
        if (self::$jci_RectangleCollisionUtil) {
            return;
        }
        self::$jci_RectangleCollisionUtil = true;
    }

    public function initFields_RectangleCollisionUtil() {
        return $this;
    }
    public function jinit_RectangleCollisionUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_RectangleCollisionUtil();
        return $this;
    }
    public static function isCollision_2_Rectangle_GPoint($rectangle, $point) {
        if ((((($point->getX_0() > (\JR::i32($rectangle->x + $rectangle->getWidth_0()))) || ($point->getY_0() > (\JR::i32($rectangle->y + $rectangle->getHeight_0())))) || ($point->getX_0() < $rectangle->x)) || ($point->getY_0() < $rectangle->y))) {
            return false;
        } else {
            return true;
        }
    }
    public static function isCollision_2_Rectangle_Rectangle($rectangle1, $rectangle2) {
        return \org\allbinary\collision\RectangleCollisionUtil::isCollision_8($rectangle1->x, $rectangle1->y, \JR::i32($rectangle1->x + $rectangle1->width), \JR::i32($rectangle1->y + $rectangle1->height), $rectangle2->x, $rectangle2->y, \JR::i32($rectangle2->x + $rectangle2->width), \JR::i32($rectangle2->y + $rectangle2->height));
    }
    public static function isCollision_8($rectX1, $rectY1, $rectX2, $rectY2, $rect2X1, $rect2Y1, $rect2X2, $rect2Y2) {
        if ((((($rect2X1 >= $rectX2) || ($rect2Y1 >= $rectY2)) || ($rect2X2 <= $rectX1)) || ($rect2Y2 <= $rectY1))) {
            return false;
        } else {
            return true;
        }
    }
    public static function isCollision_2($a1, $a2) {
        if (\JR::isA($a1, 'Rectangle') && \JR::isA($a2, 'GPoint')) {
            return self::isCollision_2_Rectangle_GPoint($a1, $a2);
        }
        if (\JR::isA($a1, 'Rectangle') && \JR::isA($a2, 'Rectangle')) {
            return self::isCollision_2_Rectangle_Rectangle($a1, $a2);
        }
        return self::isCollision_2_Rectangle_GPoint($a1, $a2);
    }
}

\org\allbinary\collision\RectangleCollisionUtil::jclinit();

