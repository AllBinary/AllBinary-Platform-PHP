<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module;

class ImageComparatorConstraints extends \java\lang\Object_ implements \org\allbinary\media\image\comparison\ImageComparatorConstraintsInterface {
    public $logUtil = null;
    public $avoidVector = null;
    public $maxNonMatchingPixelDeltas = 0;
    public $doImageComparisonEveryNthFrame = 0;
    public static $jci_ImageComparatorConstraints = false;

    public static function jclinit() {
        if (self::$jci_ImageComparatorConstraints) {
            return;
        }
        self::$jci_ImageComparatorConstraints = true;
    }

    public function initFields_ImageComparatorConstraints() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ImageComparatorConstraints_1($doImageComparisonEveryNthFrame) {
        $this->jinit_Object_0();
        $this->initFields_ImageComparatorConstraints();
        $this->doImageComparisonEveryNthFrame = $doImageComparisonEveryNthFrame;
        $this->setAvoidVector_1((new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
        return $this;
    }
    public function getAvoidVector_0() {
        return $this->avoidVector;
    }
    public function isColorAllowed_3($frame, $point, $color) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isCollisionWithAvoidRectangles_1_Rectangle($rectangle) {
        $isCollsionWithAvoidRectangles = false;
        $avoidVector = $this->getAvoidVector_0();
        $size = $avoidVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $avoidRectangle = $avoidVector->get_1($index);
            if (\org\allbinary\collision\RectangleCollisionUtil::isCollision_2($avoidRectangle, $rectangle)) {
                $isCollsionWithAvoidRectangles = true;
            }
        }
        return $isCollsionWithAvoidRectangles;
    }
    public function isCollisionWithAvoidRectangles_1_GPoint($point) {
        $isCollsionWithAvoidRectangles = false;
        $avoidVector = $this->getAvoidVector_0();
        $size = $avoidVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $avoidRectangle = $avoidVector->get_1($index);
            if (\org\allbinary\collision\RectangleCollisionUtil::isCollision_2($avoidRectangle, $point)) {
                $isCollsionWithAvoidRectangles = true;
                break;
            }
        }
        return $isCollsionWithAvoidRectangles;
    }
    public function setAvoidVector_1($avoidVector) {
        $this->avoidVector = $avoidVector;
    }
    public function getMaxNonMatchingPixelDeltas_0() {
        return $this->maxNonMatchingPixelDeltas;
    }
    public function setMaxNonMatchingPixelDeltas_1($maxNonMatchingPixelDeltas) {
        $this->maxNonMatchingPixelDeltas = $maxNonMatchingPixelDeltas;
    }
    public function isFrameAllowed_1($frame) {
        $remainder = (\JR::irem((\JR::i32($frame + 1)), $this->doImageComparisonEveryNthFrame));
        $this->logUtil->putF_3((((((' Frame: ' . ($frame)) . ' remainder: ') . ($remainder)) . ' this.doImageComparisonEveryNthFrame: ') . ($this->doImageComparisonEveryNthFrame)), $this, 'isCollisionWithAvoidRectangles');
        if (($remainder == 0)) {
            return true;
        } else {
            return false;
        }
    }
    public function isImageValid_1($bufferedImage) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function log_0() {
        $avoidVector = $this->getAvoidVector_0();
        $size = $avoidVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $avoidRectangle = $avoidVector->get_1($index);
            $this->logUtil->putF_3(('Avoid Rectangle: ' . \JR::str($avoidRectangle)), $this, 'log');
        }
    }
    public function isCollisionWithAvoidRectangles_1($a1) {
        if (\JR::isA($a1, 'Rectangle')) {
            return $this->isCollisionWithAvoidRectangles_1_Rectangle($a1);
        }
        if (\JR::isA($a1, 'GPoint')) {
            return $this->isCollisionWithAvoidRectangles_1_GPoint($a1);
        }
        return $this->isCollisionWithAvoidRectangles_1_Rectangle($a1);
    }
}

\org\allbinary\input\automation\module\ImageComparatorConstraints::jclinit();

