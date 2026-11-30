<?php
// Generated Code Do Not Modify
namespace org\allbinary\math;

class RectangleCollisionPointUtil extends \java\lang\Object_ {
    public static $jci_RectangleCollisionPointUtil = false;

    public static function jclinit() {
        if (self::$jci_RectangleCollisionPointUtil) {
            return;
        }
        self::$jci_RectangleCollisionPointUtil = true;
    }

    public function initFields_RectangleCollisionPointUtil() {
        return $this;
    }
    public function jinit_RectangleCollisionPointUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_RectangleCollisionPointUtil();
        return $this;
    }
    public static function allPointsInside_5($rectX1, $rectY1, $rectX2, $rectY2, $list) {
        $rectangleCollisionUtil = \org\allbinary\math\RectangleCollisionUtil::getInstance_0();
        $point = null;
        $index = $list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $point = $list->objectArray[$index];
            if ((!$rectangleCollisionUtil->isInside_6($rectX1, $rectY1, $rectX2, $rectY2, $point->getX_0(), $point->getY_0()))) {
                return false;
            }
        }
        return true;
    }
    public static function allPointsInsideCell_7($rectX1, $rectY1, $rectX2, $rectY2, $list, $xCellSize, $yCellSize) {
        $rectangleCollisionUtil = \org\allbinary\math\RectangleCollisionUtil::getInstance_0();
        $point = null;
        $index = $list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $point = $list->objectArray[$index];
            if ((!$rectangleCollisionUtil->isInside_6($rectX1, $rectY1, $rectX2, $rectY2, \JR::i32($point->getX_0() * $xCellSize), \JR::i32($point->getY_0() * $yCellSize)))) {
                return false;
            }
        }
        return true;
    }
}

\org\allbinary\math\RectangleCollisionPointUtil::jclinit();

