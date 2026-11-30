<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\motion;

class AllMotionRectangles extends \org\allbinary\media\image\comparison\motion\MotionRectangles {
    public static $jci_AllMotionRectangles = false;
    public static $NAME = 'allMotionRectangles_';

    public static function jclinit() {
        if (self::$jci_AllMotionRectangles) {
            return;
        }
        self::$jci_AllMotionRectangles = true;
    }

    public function initFields_AllMotionRectangles() {
        return $this;
    }
    public function jinit_AllMotionRectangles_1($imageComparisonResult) {
        $this->jinit_MotionRectangles_2(self::$NAME, $imageComparisonResult);
        $this->initFields_AllMotionRectangles();
        $this->createMotionRectangles_1($imageComparisonResult);
        return $this;
    }
    public function createMotionRectangles_1($imageComparisonInfo) {
        $vector = $imageComparisonInfo->getNonMatchingPixelVector_0();
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $pixelDelta = $vector->get_1($index);
            $this->addPixelDeltaToAMotionRectangle_1($pixelDelta);
        }
    }
    public function addPixelDeltaToExistingMotionRectangle_1($pixelDelta) {
        $vector = $this->getVector_0();
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $motionRectangle = $vector->get_1($index);
            if ($this->shouldPixelDeltaPartOfMotionRectangle_2($motionRectangle, $pixelDelta)) {
                $newWidth = \JR::i32($pixelDelta->getPoint_0()->getX_0() - $motionRectangle->getRectangle_0()->x);
                $newHeight = \JR::i32($pixelDelta->getPoint_0()->getY_0() - $motionRectangle->getRectangle_0()->y);
                if (($newWidth < $motionRectangle->getRectangle_0()->width)) {
                    $newWidth = $motionRectangle->getRectangle_0()->width;
                }
                if (($newHeight < $motionRectangle->getRectangle_0()->height)) {
                    $newHeight = $motionRectangle->getRectangle_0()->height;
                }
                $motionRectangle->getRectangle_0()->setSize_2($newWidth, $newHeight);
                return true;
            }
        }
        return false;
    }
    public function addPixelDeltaToAMotionRectangle_1($pixelDelta) {
        if ((!$this->addPixelDeltaToExistingMotionRectangle_1($pixelDelta))) {
            $newRectangle = (new \org\allbinary\media\image\comparison\motion\Rectangle())->jinit_Rectangle_4($pixelDelta->getPoint_0()->getX_0(), $pixelDelta->getPoint_0()->getY_0(), 1, 1);
            $motionRectangle = (new \org\allbinary\media\image\comparison\motion\MotionRectangle())->jinit_MotionRectangle_1($newRectangle);
            $motionRectangle->getPixelDeltaVector_0()->add_1($pixelDelta);
            $this->getVector_0()->add_1($motionRectangle);
        }
    }
    public function shouldPixelDeltaPartOfMotionRectangle_2($motionRectangle, $pixelDelta) {
        $isPixelLeftOfTheRectangle = false;
        if (($motionRectangle->getRectangle_0()->y > $pixelDelta->getPoint_0()->getY_0())) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('PixelAboveTheRectangle'));
        }
        if (($motionRectangle->getRectangle_0()->x > $pixelDelta->getPoint_0()->getX_0())) {
            $isPixelLeftOfTheRectangle = true;
        }
        if ((!$isPixelLeftOfTheRectangle)) {
            return $this->isPixelDeltaLikelyPartOfMotionRectangle_2($motionRectangle, $pixelDelta);
        }
        return false;
    }
    public function isPixelDeltaLikelyPartOfMotionRectangle_2($motionRectangle, $pixelDelta) {
        $maxX = \JR::i32($motionRectangle->getRectangle_0()->x + $motionRectangle->getRectangle_0()->width);
        $maxY = \JR::i32($motionRectangle->getRectangle_0()->y + $motionRectangle->getRectangle_0()->height);
        $horizontalDistance = \JR::i32($pixelDelta->getPoint_0()->getX_0() - $maxX);
        $verticalDistance = \JR::i32($pixelDelta->getPoint_0()->getY_0() - $maxY);
        if ((($horizontalDistance < $this->MAX_PIXEL_DISTANCE_THRESHOLD) && ($verticalDistance < $this->MAX_PIXEL_DISTANCE_THRESHOLD))) {
            return true;
        }
        return false;
    }
}

\org\allbinary\media\image\comparison\motion\AllMotionRectangles::jclinit();

