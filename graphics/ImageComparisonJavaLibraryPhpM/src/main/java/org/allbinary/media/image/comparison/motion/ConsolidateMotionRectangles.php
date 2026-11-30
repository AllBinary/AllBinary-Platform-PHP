<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\motion;

class ConsolidateMotionRectangles extends \org\allbinary\media\image\comparison\motion\MotionRectangles {
    public $logUtil = null;
    public static $jci_ConsolidateMotionRectangles = false;
    public static $NAME = 'consolidatedMotionRectangles_';

    public static function jclinit() {
        if (self::$jci_ConsolidateMotionRectangles) {
            return;
        }
        self::$jci_ConsolidateMotionRectangles = true;
    }

    public function initFields_ConsolidateMotionRectangles() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ConsolidateMotionRectangles_1($motionRectangles) {
        $this->jinit_MotionRectangles_2(self::$NAME, $motionRectangles->getImageComparisonResult_0());
        $this->initFields_ConsolidateMotionRectangles();
        $vector = $motionRectangles->getVector_0();
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $motionRectangle = $vector->get_1($index);
            $vector->add_1($motionRectangle->clone_0());
        }
        $this->consolidateMotionRectangles_0();
        return $this;
    }
    public function consolidateMotionRectangles_0() {
        $vector = $this->getVector_0();
        $this->logUtil->putF_3(('Start - Size Before: ' . ($vector->size_0())), $this, 'consolidateMotionRectangleConstraints');
        $removeVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $motionRectangle = $vector->get_1($index);
            $i = \JR::i32($index + 1);
            for (; ($i < $vector->size_0()); $i = \JR::i32($i + 1)) {
                $motionRectangle2 = $vector->get_1($i);
                $rectangle = $motionRectangle->getRectangle_0();
                $rectangle2 = $motionRectangle2->getRectangle_0();
                $x2 = \JR::i32($rectangle->x + $rectangle->width);
                $y2 = \JR::i32($rectangle->y + $rectangle->height);
                $rightX = \JR::i32($rectangle2->x + $rectangle2->width);
                $bottomY = \JR::i32($rectangle2->y + $rectangle2->height);
                if ((((($rectangle->x <= $rectangle2->x) && ($rectangle->y <= $rectangle2->y)) && ($x2 >= $rightX)) && ($y2 >= $bottomY))) {
                    $removeVector->add_1($motionRectangle2);
                }
            }
        }
        $this->remove_1($removeVector);
    }
    public function remove_1($removeVector) {
        $vector = $this->getVector_0();
        $size = $removeVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $vector->remove_1($removeVector->get_1($index));
        }
    }
}

\org\allbinary\media\image\comparison\motion\ConsolidateMotionRectangles::jclinit();

