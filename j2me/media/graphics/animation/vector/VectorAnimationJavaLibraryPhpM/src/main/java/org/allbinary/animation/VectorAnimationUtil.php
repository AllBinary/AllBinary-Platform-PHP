<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class VectorAnimationUtil extends \java\lang\Object_ {
    public static $jci_VectorAnimationUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_VectorAnimationUtil) {
            return;
        }
        self::$jci_VectorAnimationUtil = true;
        self::$instance = (new \org\allbinary\animation\VectorAnimationUtil())->jinit_VectorAnimationUtil_0();
    }

    public function initFields_VectorAnimationUtil() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_VectorAnimationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_VectorAnimationUtil();
        return $this;
    }
    public function toAnimationArrayFromListOfPointListWithPointsPerFrame_2($vector, $pointsPerFrame) {
        $size = $vector->size_0();
        $points = \JR::newArray3($size, $pointsPerFrame, 2, 0);
        $nextBasicArrayList = null;
        $framePoints = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextBasicArrayList = $vector->objectArray[$index];
            $framePoints = $this->toFrameArrayFromPointBasicArrayList_1($nextBasicArrayList);
            $pointIndex = 0;
            for (; ($pointIndex < \count($framePoints)); $pointIndex = \JR::i32($pointIndex + 1)) {
                $points[$index][$pointIndex][0] = $framePoints[$pointIndex][0];
                $points[$index][$pointIndex][1] = $framePoints[$pointIndex][1];
            }
        }
        return $points;
    }
    public function toAnimationArrayFromListOfPointList_1($vector) {
        $size = $vector->size_0();
        $points = \JR::newArray3($size, 0, 0, 0);
        $nextBasicArrayList = null;
        $framePoints = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextBasicArrayList = $vector->objectArray[$index];
            $framePoints = $this->toFrameArrayFromPointBasicArrayList_1($nextBasicArrayList);
            $points[$index] = \JR::newArray2(\count($framePoints), 2, 0);
            $pointIndex = 0;
            for (; ($pointIndex < \count($framePoints)); $pointIndex = \JR::i32($pointIndex + 1)) {
                $points[$index][$pointIndex][0] = $framePoints[$pointIndex][0];
                $points[$index][$pointIndex][1] = $framePoints[$pointIndex][1];
            }
        }
        return $points;
    }
    public function toFrameArrayFromPointBasicArrayList_1($list) {
        $points = \JR::newArray2($list->size_0(), 2, 0);
        $size = $list->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextPoint = $list->objectArray[$index];
            $points[$index][0] = $nextPoint->getX_0();
            $points[$index][1] = $nextPoint->getY_0();
        }
        return $points;
    }
}

\org\allbinary\animation\VectorAnimationUtil::jclinit();

